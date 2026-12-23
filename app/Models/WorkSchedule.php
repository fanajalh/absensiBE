<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;

class WorkSchedule extends Model
{
    public const ACTIVE_CACHE_KEY = 'work_schedule:active:v3';

    protected $fillable = [
        'name',
        'office_address',
        'latitude',
        'longitude',
        'radius_meters',
        'gps_required',
        'check_in_start',
        'check_in_end',
        'late_after',
        'check_out_start',
        'is_active',
    ];

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget(self::ACTIVE_CACHE_KEY));
        static::deleted(fn () => Cache::forget(self::ACTIVE_CACHE_KEY));
    }

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'radius_meters' => 'integer',
            'gps_required' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public static function active(): self
    {
        // Cache plain array only — Laravel 13 disables PHP class unserialization in cache by default.
        $attrs = Cache::remember(self::ACTIVE_CACHE_KEY, now()->addMinutes(10), function (): array {
            $record = static::query()->where('is_active', true)->first()
                ?? static::query()->first();

            if ($record) {
                return $record->getAttributes();
            }

            return [
                'name' => 'Kantor Utama Griyasoft',
                'office_address' => 'Banjarnegara, Jawa Tengah',
                'latitude' => -7.3900000,
                'longitude' => 109.6900000,
                'radius_meters' => 100,
                'gps_required' => true,
                'check_in_start' => '07:00:00',
                'check_in_end' => '09:00:00',
                'late_after' => '08:00:00',
                'check_out_start' => '16:00:00',
                'is_active' => true,
            ];
        });

        if (! is_array($attrs)) {
            Cache::forget(self::ACTIVE_CACHE_KEY);

            return static::query()->where('is_active', true)->first()
                ?? static::query()->first()
                ?? new self([
                    'name' => 'Kantor Utama Griyasoft',
                    'office_address' => 'Banjarnegara, Jawa Tengah',
                    'latitude' => -7.3900000,
                    'longitude' => 109.6900000,
                    'radius_meters' => 100,
                    'gps_required' => true,
                    'check_in_start' => '07:00:00',
                    'check_in_end' => '09:00:00',
                    'late_after' => '08:00:00',
                    'check_out_start' => '16:00:00',
                    'is_active' => true,
                ]);
        }

        $model = new self;
        $model->setRawAttributes($attrs, true);
        $model->exists = ! empty($attrs['id']);

        return $model;
    }

    /**
     * Validate that check-in happens strictly within the configured server-time window.
     */
    public function checkInWindowError(Carbon $now): ?string
    {
        $date = $now->toDateString();
        $startStr = trim((string) ($this->check_in_start ?? ''));
        $endStr = trim((string) ($this->check_in_end ?? ''));

        if ($startStr !== '') {
            $start = Carbon::parse($date.' '.$startStr);
            if ($now->lessThan($start)) {
                return 'Absen masuk belum dibuka. Jam masuk dimulai pukul '.$start->format('H:i').' WIB.';
            }
            if ($endStr !== '') {
                $end = Carbon::parse($date.' '.$endStr);
                if ($end->greaterThan($start) && $now->greaterThan($end)) {
                    return 'Waktu absen masuk hari ini sudah berakhir (batas '.$end->format('H:i').' WIB).';
                }
            }
        }

        return null;
    }

    /**
     * Validate that check-out is only allowed at or after check_out_start (server time).
     */
    public function checkOutWindowError(Carbon $now): ?string
    {
        $outStr = trim((string) ($this->check_out_start ?? ''));
        if ($outStr !== '') {
            $outStart = Carbon::parse($now->toDateString().' '.$outStr);
            if ($now->lessThan($outStart)) {
                return 'Belum waktunya absen pulang. Absen pulang baru dibuka mulai pukul '.$outStart->format('H:i').' WIB.';
            }
        }

        return null;
    }

    /**
     * Reject invalid / zeroed coordinates.
     */
    public function coordinateError(float $lat, float $lng): ?string
    {
        if (abs($lat) < 0.0001 && abs($lng) < 0.0001) {
            return 'Koordinat GPS tidak valid (0, 0). Aktifkan GPS asli perangkat Anda.';
        }

        return null;
    }

    /**
     * Calculate Haversine distance in meters from this office location.
     */
    public function distanceMeters(float $lat, float $lng): int
    {
        $earthRadius = 6371000;
        $dLat = deg2rad($lat - $this->latitude);
        $dLng = deg2rad($lng - $this->longitude);

        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($this->latitude)) * cos(deg2rad($lat)) * sin($dLng / 2) ** 2;

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return (int) round($earthRadius * $c);
    }
}
