<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\AdminNotification;
use App\Services\BackupService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;

/**
 * متحكم النسخ الاحتياطية (BackupController)
 * محمي بالكامل للمدير المسجّل دخوله فقط. يتحقق من سلامة كل نسخة قبل إعلان النجاح.
 */
class BackupController extends Controller
{
    public function __construct(private BackupService $backups)
    {
    }

    public function index(): View
    {
        $items = $this->backups->listBackups();
        $backupDir = 'storage/app/private/backups';

        return view('backups.index', compact('items', 'backupDir'));
    }

    public function store(): RedirectResponse
    {
        try {
            $result = $this->backups->createBackup();

            ActivityLog::record(
                'created',
                'backup',
                "تم إنشاء نسخة احتياطية موثّقة: {$result['filename']}",
                "Created verified backup: {$result['filename']}"
            );

            AdminNotification::notifyAdmin(
                'backup',
                'تم إنشاء نسخة احتياطية بنجاح',
                'Backup created and verified',
                "الملف: {$result['filename']} (" . number_format($result['size'] / 1024, 1) . ' KB)',
                "File: {$result['filename']} (" . number_format($result['size'] / 1024, 1) . ' KB)',
                '/admin/backups'
            );

            return redirect()->route('backups.index')->with('success', __('ui.backup_created_success'));
        } catch (Throwable $e) {
            return redirect()->route('backups.index')->withErrors(['backup' => __('ui.backup_failed') . ' (' . $e->getMessage() . ')']);
        }
    }

    public function download(string $filename): BinaryFileResponse|RedirectResponse
    {
        $path = $this->backups->resolveSafePath($filename);
        if (! $path) {
            return redirect()->route('backups.index')->withErrors(['backup' => __('ui.backup_not_found')]);
        }

        return response()->download($path, basename($path), [
            'Content-Type' => 'application/zip',
        ]);
    }

    public function restore(string $filename): RedirectResponse
    {
        try {
            $this->backups->restoreBackup($filename);

            ActivityLog::record(
                'updated',
                'backup',
                "تمت استعادة النسخة الاحتياطية: {$filename}",
                "Restored backup: {$filename}"
            );

            return redirect()->route('backups.index')->with('success', __('ui.backup_restored_success'));
        } catch (Throwable $e) {
            return redirect()->route('backups.index')->withErrors(['backup' => __('ui.backup_restore_failed') . ' (' . $e->getMessage() . ')']);
        }
    }

    public function destroy(string $filename): RedirectResponse
    {
        $path = $this->backups->resolveSafePath($filename);
        if (! $path) {
            return redirect()->route('backups.index')->withErrors(['backup' => __('ui.backup_not_found')]);
        }

        File::delete($path);

        ActivityLog::record(
            'deleted',
            'backup',
            "تم حذف النسخة الاحتياطية: {$filename}",
            "Deleted backup: {$filename}"
        );

        return redirect()->route('backups.index')->with('success', __('ui.deleted_success'));
    }
}
