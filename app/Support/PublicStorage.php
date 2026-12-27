<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

final class PublicStorage
{
    /**
     * @var array<int, string>
     */
    private const NON_STORED_PREFIXES = ['http://', 'https://', '/', 'images/'];

    public static function url(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://', '/'])) {
            return $path;
        }

        if (Str::startsWith($path, 'images/')) {
            return asset($path);
        }

        if (config('filesystems.disks.public.driver') !== 'local') {
            return Storage::disk('public')->url($path);
        }

        return asset('storage/'.ltrim($path, '/'));
    }

    public static function isStored(?string $path): bool
    {
        return filled($path) && ! Str::startsWith($path, self::NON_STORED_PREFIXES);
    }
}
