<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Student extends Model
{
    protected $fillable = [
        'user_id',
        'school_id',
        'major_id',
        'mentor_id',
        'nis',
        'gender',
        'phone',
        'address',
        'has_laptop',
        'is_boarding',
        'start_date',
        'end_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'has_laptop' => 'boolean',
            'is_boarding' => 'boolean',
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function major(): BelongsTo
    {
        return $this->belongsTo(Major::class);
    }

    public function mentor(): BelongsTo
    {
        return $this->belongsTo(Mentor::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function todayAttendance(): HasOne
    {
        return $this->hasOne(Attendance::class)->whereDate('date', today());
    }

    public function getDurationLabelAttribute(): string
    {
        if (! $this->start_date || ! $this->end_date) {
            return '-';
        }

        $months = max(1, (int) round($this->start_date->diffInDays($this->end_date) / 30));

        return "{$months} Bulan";
    }
}
