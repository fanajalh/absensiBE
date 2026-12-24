<?php

namespace App\Models;

use App\Support\PrivateFileUrl;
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

        $path = self::privateStoragePath($path);

        return PrivateFileUrl::forPath($path);
    }

    public static function privateStoragePath(string $path): string
    {
        return str_starts_with($path, 'private/') ? substr($path, strlen('private/')) : $path;
    }

    public static function deletePrivateFile(?string $path): void
    {
        if ($path && ! self::query()->where(function ($query) use ($path): void {
            foreach (['check_in_photo', 'check_out_photo', 'attachment'] as $column) {
                $query->orWhere($column, $path);
            }
        })->exists()) {
            Storage::disk('local')->delete(self::privateStoragePath($path));
        }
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
