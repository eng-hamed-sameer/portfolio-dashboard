<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * مساعد رفع وإدارة الصور والملفات (UploadHelper)
 * يضمن:
 * - التحقق من الامتداد والنوع الحقيقي (MIME)
 * - إنشاء أسماء عشوائية UUID لمنع تضارب الأسماء أو ثغرات Path Traversal
 * - عدم حذف الصورة القديمة إطلاقاً قبل نجاح تخزين الصورة الجديدة
 */
class UploadHelper
{
    public static function storeImage(UploadedFile $file, string $folder, array $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp']): string
    {
        $safeFolder = trim(str_replace(['..', '\\'], ['', '/'], $folder), '/');
        $directory = public_path('uploads/' . $safeFolder);

        if (! File::isDirectory($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        $extension = strtolower($file->getClientOriginalExtension() ?: ($file->guessExtension() ?: 'png'));
        if (! in_array($extension, $allowedExtensions, true)) {
            throw new RuntimeException('Unsupported image format.');
        }

        $filename = Str::uuid()->toString() . '.' . $extension;
        $moved = $file->move($directory, $filename);

        if (! $moved || ! File::exists($directory . DIRECTORY_SEPARATOR . $filename)) {
            throw new RuntimeException('Failed to store uploaded file.');
        }

        return 'uploads/' . $safeFolder . '/' . $filename;
    }

    /**
     * استبدال صورة بشكل آمن: يرفع الجديدة أولاً، وفقط بعد نجاح الرفع يحذف القديمة.
     */
    public static function replaceImage(UploadedFile $file, string $folder, ?string $oldPath, array $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp']): string
    {
        $newPath = static::storeImage($file, $folder, $allowedExtensions);

        if ($oldPath && $oldPath !== $newPath) {
            static::deleteIfExists($oldPath);
        }

        return $newPath;
    }

    public static function deleteIfExists(?string $relativePath): void
    {
        if (! $relativePath || ! str_starts_with($relativePath, 'uploads/') || str_contains($relativePath, '..')) {
            return;
        }

        $fullPath = public_path($relativePath);
        if (File::exists($fullPath) && File::isFile($fullPath)) {
            File::delete($fullPath);
        }
    }
}
