<?php

namespace App\Models;

use App\Support\PrivateFileUrl;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Project extends Model
{
    protected $fillable = [
        'student_id',
        'name',
        'client',
        'category',
        'status',
        'start_date',
        'due_date',
        'project_url',
        'file_path',
        'description',
    ];

    protected function casts(): array
    {
        return ['start_date' => 'date', 'due_date' => 'date'];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function getFileUrlAttribute(): ?string
    {
        if (! $this->file_path) {
            return null;
        }
        $path = Attendance::privateStoragePath($this->file_path);

        return PrivateFileUrl::forPath($path);
    }

    public static function deletePrivateFile(?string $path): void
    {
        if ($path && ! self::query()->where('file_path', $path)->exists()) {
            Storage::disk('local')->delete(Attendance::privateStoragePath($path));
        }
    }
}
