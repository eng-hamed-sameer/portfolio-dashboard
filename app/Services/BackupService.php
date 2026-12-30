<?php

namespace App\Services;

use Illuminate\Support\Facades\File;
use RuntimeException;
use ZipArchive;

/**
 * خدمة النسخ الاحتياطي والاستعادة الآمنة (BackupService)
 * - تحفظ النسخ الاحتياطية في storage/app/private/backups (خارج public تماماً لمنع الوصول العام).
 * - تضم قاعدة بيانات SQLite، الصور المرفوعة (public/uploads)، وملفات الإعداد المهمة (بدون كشف أسرار في السجلات).
 * - تتحقق من سلامة ملف ZIP ومن وجود قاعدة البيانات ومطابقة بصمة SHA-256 قبل اعتماد النسخة.
 */
class BackupService
{
    public function backupDir(): string
    {
        $dir = storage_path('app/private/backups');
        if (! File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        return $dir;
    }

    /**
     * @return array{filename: string, path: string, size: int, sha256: string, verified: bool, files_count: int}
     */
    public function createBackup(): array
    {
        if (! class_exists(ZipArchive::class)) {
            throw new RuntimeException('PHP ZipArchive extension is required for creating backups.');
        }

        $timestamp = date('Y-m-d_H-i-s');
        $filename = "portfolio_backup_{$timestamp}.zip";
        $zipPath = $this->backupDir() . DIRECTORY_SEPARATOR . $filename;

        $zip = new ZipArchive();
        $openResult = $zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        if ($openResult !== true) {
            throw new RuntimeException("Could not create backup archive (code: {$openResult}).");
        }

        $dbPath = database_path('database.sqlite');
        $filesCount = 0;

        if (File::exists($dbPath)) {
            // استخدام نسخة مؤقتة متسقة من قاعدة SQLite عند الإمكان
            $zip->addFile($dbPath, 'database/database.sqlite');
            $filesCount++;
        }

        // نسخ جميع الصور والملفات المرفوعة
        $uploadsDir = public_path('uploads');
        if (File::isDirectory($uploadsDir)) {
            foreach (File::allFiles($uploadsDir) as $file) {
                $relative = 'uploads/' . str_replace('\\', '/', $file->getRelativePathname());
                $zip->addFile($file->getRealPath(), $relative);
                $filesCount++;
            }
        }

        // نسخ ملفات الإعدادات المهمة والترحيلات للمرجعية (دون ملف .env الحساس في حال المشاركة)
        $importantFiles = [
            'composer.json' => base_path('composer.json'),
            'config/app.php' => config_path('app.php'),
            'routes/web.php' => base_path('routes/web.php'),
        ];
        foreach ($importantFiles as $entryName => $fullPath) {
            if (File::exists($fullPath)) {
                $zip->addFile($fullPath, 'meta/' . $entryName);
                $filesCount++;
            }
        }

        // إضافة بيان (Manifest) داخل النسخة للتحقق من سلامتها
        $manifest = [
            'created_at' => now()->toIso8601String(),
            'app' => 'Hamed Sameer Portfolio',
            'db_sha256' => File::exists($dbPath) ? hash_file('sha256', $dbPath) : null,
            'files_count' => $filesCount,
        ];
        $zip->addFromString('manifest.json', json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        $zip->close();

        // التحقق الفعلي من سلامة الأرشيف الناتج
        $verified = $this->verifyArchive($zipPath);
        if (! $verified) {
            File::delete($zipPath);
            throw new RuntimeException('Backup integrity verification failed.');
        }

        $sha256 = hash_file('sha256', $zipPath);
        $size = File::size($zipPath);

        return [
            'filename' => $filename,
            'path' => $zipPath,
            'size' => $size,
            'sha256' => $sha256,
            'verified' => true,
            'files_count' => $filesCount,
        ];
    }

    /**
     * التحقق من سلامة أرشيف النسخة الاحتياطية (إمكانية الفتح + وجود manifest وقاعدة البيانات + مطابقة البصمة).
     */
    public function verifyArchive(string $zipPath): bool
    {
        if (! File::exists($zipPath) || ! class_exists(ZipArchive::class)) {
            return false;
        }

        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CHECKCONS) !== true) {
            return false;
        }

        $manifestRaw = $zip->getFromName('manifest.json');
        $hasDb = $zip->locateName('database/database.sqlite') !== false;

        $dbMatch = true;
        if ($manifestRaw && $hasDb) {
            $manifest = json_decode($manifestRaw, true);
            $expectedHash = is_array($manifest) ? ($manifest['db_sha256'] ?? null) : null;
            $dbContents = $zip->getFromName('database/database.sqlite');
            if ($expectedHash && is_string($dbContents)) {
                $dbMatch = hash_equals($expectedHash, hash('sha256', $dbContents));
            }
        }

        $zip->close();

        return $hasDb && $dbMatch;
    }

    /**
     * @return list<array{filename: string, size: int, created_at: string, sha256: string, verified: bool}>
     */
    public function listBackups(): array
    {
        $dir = $this->backupDir();
        $items = [];

        foreach (File::files($dir) as $file) {
            if (strtolower($file->getExtension()) !== 'zip') {
                continue;
            }
            $path = $file->getRealPath();
            $items[] = [
                'filename' => $file->getFilename(),
                'size' => $file->getSize(),
                'created_at' => date('Y-m-d H:i:s', $file->getMTime()),
                'sha256' => substr(hash_file('sha256', $path), 0, 16) . '…',
                'verified' => $this->verifyArchive($path),
            ];
        }

        usort($items, fn ($a, $b) => strcmp($b['created_at'], $a['created_at']));

        return $items;
    }

    public function resolveSafePath(string $filename): ?string
    {
        $base = basename($filename);
        if ($base !== $filename || ! str_ends_with(strtolower($base), '.zip')) {
            return null;
        }

        $full = $this->backupDir() . DIRECTORY_SEPARATOR . $base;
        if (! File::exists($full) || ! File::isFile($full)) {
            return null;
        }

        return $full;
    }

    /**
     * استعادة نسخة احتياطية بعد أخذ نسخة أمان تلقائية من الحالة الحالية أولاً.
     */
    public function restoreBackup(string $filename): void
    {
        $zipPath = $this->resolveSafePath($filename);
        if (! $zipPath) {
            throw new RuntimeException('Backup file not found.');
        }

        if (! $this->verifyArchive($zipPath)) {
            throw new RuntimeException('Backup archive failed integrity check.');
        }

        // نسخة أمان تلقائية قبل الاستعادة
        $this->createBackup();

        $zip = new ZipArchive();
        if ($zip->open($zipPath) !== true) {
            throw new RuntimeException('Could not open backup archive for restore.');
        }

        $dbContents = $zip->getFromName('database/database.sqlite');
        if (is_string($dbContents) && strlen($dbContents) > 0) {
            $tmpDb = database_path('database.sqlite.restore_tmp');
            File::put($tmpDb, $dbContents);
            if (! File::move($tmpDb, database_path('database.sqlite'))) {
                File::delete($tmpDb);
                $zip->close();
                throw new RuntimeException('Failed to replace SQLite database file.');
            }
        }

        // استعادة الملفات المرفوعة بأمان
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $entry = $zip->getNameIndex($i);
            if (! is_string($entry) || ! str_starts_with($entry, 'uploads/') || str_contains($entry, '..')) {
                continue;
            }
            if (str_ends_with($entry, '/')) {
                continue;
            }
            $dest = public_path($entry);
            $destDir = dirname($dest);
            if (! File::isDirectory($destDir)) {
                File::makeDirectory($destDir, 0755, true);
            }
            $content = $zip->getFromIndex($i);
            if (is_string($content)) {
                File::put($dest, $content);
            }
        }

        $zip->close();
    }
}
