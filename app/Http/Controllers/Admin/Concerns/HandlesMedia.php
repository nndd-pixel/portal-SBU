<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

trait HandlesMedia
{
    /**
     * Store an uploaded media file on the configured media disk.
     */
    protected function storeMedia(UploadedFile $file, string $directory): string
    {
        $disk = (string) config('portal.media_disk', 'public');
        $path = $file->store($directory, $disk);

        return is_string($path) ? $path : '';
    }

    /**
     * Remove a stored media file from the configured media disk.
     */
    protected function deleteMedia(?string $path): void
    {
        if ($path === null || $path === '') {
            return;
        }

        $disk = (string) config('portal.media_disk', 'public');

        if (Storage::disk($disk)->exists($path)) {
            Storage::disk($disk)->delete($path);
        }
    }
}
