<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

class MediaStorage
{
    public static function uploadDisk(): string
    {
        return (string) config('filesystems.upload_disk', 'public');
    }

    public static function disk(?string $path = null): string
    {
        $cleanPath = ltrim((string) $path, '/');

        if ($cleanPath !== '' && is_file(public_path('storage-assets/' . $cleanPath))) {
            return 'public';
        }

        return self::uploadDisk();
    }

    public static function url(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        $cleanPath = ltrim($path, '/');

        if (is_file(public_path('storage-assets/' . $cleanPath))) {
            return asset('storage/' . $cleanPath);
        }

        if (self::uploadDisk() === 'supabase') {
            return Storage::disk('supabase')->url($cleanPath);
        }

        return asset('storage/' . $cleanPath);
    }
}
