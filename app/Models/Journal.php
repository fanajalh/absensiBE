<?php

namespace App\Models;

use App\Support\PrivateFileUrl;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Journal extends Model
{
    protected $fillable = [
        'student_id',
        'date',
        'title',
        'activity',
        'obstacles',
        'progress',
        'photo',
        'status',
        'mentor_note',
    ];

    protected function casts(): array
    {
        return ['date' => 'date'];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function getPhotoUrlAttribute(): ?string
    {
        if (! $this->photo) {
            return null;
        }

        $path = Attendance::privateStoragePath($this->photo);

        return PrivateFileUrl::forPath($path);
    }

    public static function deletePrivateFile(?string $path): void
    {
        if ($path && ! self::query()->where('photo', $path)->exists()) {
            Storage::disk('local')->delete(Attendance::privateStoragePath($path));
        }
    }
}
