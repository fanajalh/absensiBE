<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;

class PrivateFileUrl
{
    public static function forPath(string $path): ?string
    {
        $disk = Storage::disk('local');
        if (! $disk->exists($path)) {
            return null;
        }

        return URL::temporarySignedRoute(
            'private-files.show',
            now()->addMinutes(10),
            ['path' => $path],
        );
    }
}
