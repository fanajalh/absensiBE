<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Attendance extends Model
{
    protected $fillable = [
        'student_id',
        'date',
        'check_in_at',
        'check_in_lat',
        'check_in_lng',
        'check_in_distance',
        'check_in_photo',
        'check_out_at',
        'check_out_lat',
        'check_out_lng',
        'check_out_distance',
        'check_out_photo',
        'status',
        'notes',
        'attachment',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'check_in_at' => 'datetime',
            'check_out_at' => 'datetime',
            'check_in_lat' => 'float',
            'check_in_lng' => 'float',
            'check_out_lat' => 'float',
            'check_out_lng' => 'float',
            'check_in_distance' => 'integer',
            'check_out_distance' => 'integer',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    private static function resolveStorageUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        $relative = 'storage/'.ltrim($path, '/');

        if (app()->runningInConsole() || ! request()) {
            return asset($relative);
        }

        return rtrim(request()->getSchemeAndHttpHost(), '/').'/'.$relative;
    }

    public function getCheckInPhotoUrlAttribute(): ?string
    {
        return self::resolveStorageUrl($this->check_in_photo);
    }

    public function getCheckOutPhotoUrlAttribute(): ?string
    {
        return self::resolveStorageUrl($this->check_out_photo);
    }

    public function getAttachmentUrlAttribute(): ?string
    {
        return self::resolveStorageUrl($this->attachment);
    }
}
