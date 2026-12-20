<?php

namespace App\Support;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SecurityHelper
{
    public const REGISTER_OPTIONS_CACHE = 'register_options:v2';
    public const LANDING_HOME_CACHE = 'landing:home:v2';
    public const ADMIN_STUDENT_COUNT_CACHE = 'admin:student_count';

    /**
     * Neutralize spreadsheet formula injection (=, +, -, @, tab, CR) in CSV cells.
     */
    public static function sanitizeCsvCell(mixed $value): string
    {
        $str = (string) ($value ?? '');
        if ($str !== '' && preg_match('/^[\=\+\-\@\t\r]/', $str) === 1) {
            return "'".$str;
        }

        return $str;
    }

    public static function sanitizeCsvRow(array $row): array
    {
        return array_map([self::class, 'sanitizeCsvCell'], $row);
    }

    /**
     * Strictly parse YYYY-MM into [startDate, endDate] for index-friendly range queries.
     *
     * @return array{0: string, 1: string}|null
     */
    public static function parseMonthRange(string $month): ?array
    {
        if (preg_match('/^(\d{4})-(0[1-9]|1[0-2])$/', trim($month), $m) !== 1) {
            return null;
        }

        $start = Carbon::createFromDate((int) $m[1], (int) $m[2], 1)->startOfMonth();

        return [$start->toDateString(), $start->copy()->endOfMonth()->toDateString()];
    }

    /**
     * Validate & store a data:image/* base64 payload safely (checks size & binary magic bytes).
     */
    public static function storeValidatedBase64Image(?string $dataUrl, string $folder, int $maxBytes = 5242880): ?string
    {
        if (! is_string($dataUrl) || strlen($dataUrl) > (int) ($maxBytes * 1.4)) {
            return null;
        }

        if (preg_match('/^data:image\/(jpeg|jpg|png|webp);base64,([A-Za-z0-9+\/=\r\n]+)$/', $dataUrl, $matches) !== 1) {
            return null;
        }

        $binary = base64_decode($matches[2], true);
        if ($binary === false || strlen($binary) === 0 || strlen($binary) > $maxBytes) {
            return null;
        }

        $info = @getimagesizefromstring($binary);
        if ($info === false) {
            return null;
        }

        $ext = match ($info[2] ?? null) {
            IMAGETYPE_JPEG => 'jpg',
            IMAGETYPE_PNG => 'png',
            IMAGETYPE_WEBP => 'webp',
            default => null,
        };

        if ($ext === null) {
            return null;
        }

        $path = trim($folder, '/').'/'.Str::random(32).'.'.$ext;
        Storage::disk('public')->put($path, $binary);

        return $path;
    }

    public static function forgetRegisterOptions(): void
    {
        Cache::forget(self::REGISTER_OPTIONS_CACHE);
    }

    public static function forgetLandingHome(): void
    {
        Cache::forget(self::LANDING_HOME_CACHE);
    }

    public static function forgetAdminCounts(): void
    {
        Cache::forget(self::ADMIN_STUDENT_COUNT_CACHE);
        Cache::forget(self::LANDING_HOME_CACHE);
    }
}
