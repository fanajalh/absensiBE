<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Support\SecurityHelper;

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

    public function payments(): HasMany
    {
        return $this->hasMany(StudentPayment::class);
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

    /**
     * Automatically move APPROVED students whose end_date has passed into COMPLETED (Alumni).
     */
    public static function autoGraduateExpired(): int
    {
        $expired = static::query()
            ->where('status', 'APPROVED')
            ->whereNotNull('end_date')
            ->whereDate('end_date', '<', today())
            ->get(['id', 'user_id', 'end_date']);

        if ($expired->isEmpty()) {
            return 0;
        }

        $ids = $expired->pluck('id')->all();
        $updated = static::query()->whereIn('id', $ids)->update([
            'status' => 'COMPLETED',
            'updated_at' => now(),
        ]);

        foreach ($expired as $student) {
            UserNotification::notifyUser(
                $student->user_id,
                'student_graduated',
                'Selamat! Status PKL Selesai',
                'Masa PKL kamu telah berakhir dan status akun otomatis dipindahkan ke Alumni.',
                ['student_id' => $student->id]
            );
        }

        SecurityHelper::forgetAdminCounts();

        return $updated;
    }
}
