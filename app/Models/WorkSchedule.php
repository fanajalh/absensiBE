<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkSchedule extends Model
{
    protected $fillable = [
        'name',
        'office_address',
        'latitude',
        'longitude',
        'radius_meters',
        'check_in_start',
        'check_in_end',
        'late_after',
        'check_out_start',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'radius_meters' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public static function active(): self
    {
        return static::query()->where('is_active', true)->first()
            ?? static::query()->first()
            ?? new self([
                'name' => 'Kantor Utama Griyasoft',
                'office_address' => 'Banjarnegara, Jawa Tengah',
                'latitude' => -7.3900000,
                'longitude' => 109.6900000,
                'radius_meters' => 100,
                'check_in_start' => '07:00:00',
                'check_in_end' => '09:00:00',
                'late_after' => '08:00:00',
                'check_out_start' => '16:00:00',
                'is_active' => true,
            ]);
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
