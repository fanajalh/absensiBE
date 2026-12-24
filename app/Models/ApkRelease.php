<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApkRelease extends Model
{
    protected $fillable = [
        'version',
        'build_number',
        'release_notes',
        'file_path',
        'file_size',
        'sha256',
        'released_at',
    ];

    protected function casts(): array
    {
        return [
            'build_number' => 'integer',
            'file_size' => 'integer',
            'released_at' => 'datetime',
        ];
    }
}
