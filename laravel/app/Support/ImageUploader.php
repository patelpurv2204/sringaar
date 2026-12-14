<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Saves admin image uploads under public/uploads and returns a
 * root-relative URL ("/uploads/products/abc.jpg") that works in every
 * blade, in CSS background-image values and in the JSON catalog.
 *
 * Note: the file is copied manually instead of UploadedFile::move() because
 * Symfony's move() hard-fails when PHP's is_writable() returns false (seen
 * on Windows/OneDrive setups) even though the directory accepts writes.
 */
class ImageUploader
{
    public static function upload(?UploadedFile $file, string $folder = 'general'): ?string
    {
        if (! $file || ! $file->isValid()) {
            return null;
        }

        $dir = public_path('uploads/' . trim($folder, '/'));
        File::ensureDirectoryExists($dir, 0755, true);

        $name   = date('Ymd_His') . '_' . Str::random(8) . '.' . ($file->guessExtension() ?: 'jpg');
        $target = $dir . DIRECTORY_SEPARATOR . $name;

        if (! @copy($file->getRealPath(), $target)) {
            throw new RuntimeException("Could not save upload to {$dir}");
        }

        @chmod($target, 0644);

        return '/uploads/' . trim($folder, '/') . '/' . $name;
    }

    /**
     * Delete a previously uploaded file (only touches paths inside public/uploads).
     */
    public static function delete(?string $path): void
    {
        if (! $path || ! str_starts_with($path, '/uploads/')) {
            return;
        }

        $absolute = public_path(ltrim($path, '/'));

        if (is_file($absolute)) {
            @unlink($absolute);
        }
    }
}
