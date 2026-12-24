<?php

namespace App\Models;

use App\Support\PrivateFileUrl;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class StudentPayment extends Model
{
    public const BOARDING_AMOUNT = 300000;

    public const PP_AMOUNT = 100000;

    public const BOARDING_LABEL = 'BOARDING (KOS)';

    public const PP_LABEL = 'PP (LAJU)';

    protected $fillable = [
        'student_id',
        'title',
        'period_type',
        'due_date',
        'amount',
        'paid_at',
        'status',
        'notes',
        'proof_photo',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'due_date' => 'date',
            'paid_at' => 'date',
        ];
    }

    public function getProofUrlAttribute(): ?string
    {
        if (! $this->proof_photo) {
            return null;
        }

        $path = Attendance::privateStoragePath($this->proof_photo);

        return PrivateFileUrl::forPath($path);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public static function deleteUnusedProof(?string $path): void
    {
        if ($path && ! self::where('proof_photo', $path)->exists()) {
            if (str_starts_with($path, 'private/') || Storage::disk('local')->exists($path)) {
                Storage::disk('local')->delete(Attendance::privateStoragePath($path));
            } else {
                Storage::disk('public')->delete($path);
            }
        }
    }

    public static function syncMonthlyBillsForStudent(Student $student): int
    {
        if (! $student->start_date || ! $student->end_date) {
            return 0;
        }

        if (! in_array($student->status, ['APPROVED', 'COMPLETED'], true)) {
            return 0;
        }

        $months = min(24, max(1, (int) round($student->start_date->diffInDays($student->end_date) / 30)));
        $indonesianMonths = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        $existingPayments = self::query()
            ->where('student_id', $student->id)
            ->get(['title', 'due_date']);

        $existingMonths = $existingPayments
            ->filter(fn (self $p) => $p->due_date !== null)
            ->map(fn (self $p) => $p->due_date->format('Y-m'))
            ->all();

        $existingTitles = $existingPayments
            ->pluck('title')
            ->map(fn ($t) => mb_strtolower(trim((string) $t)))
            ->all();

        $isBoarding = (bool) $student->is_boarding;
        $periodType = $isBoarding ? self::BOARDING_LABEL : self::PP_LABEL;
        $amount = $isBoarding ? self::BOARDING_AMOUNT : self::PP_AMOUNT;
        $created = 0;

        for ($i = 0; $i < $months; $i++) {
            $monthStart = $student->start_date->copy()->startOfMonth()->addMonths($i);
            $ym = $monthStart->format('Y-m');
            $title = ($indonesianMonths[$monthStart->month] ?? $monthStart->format('F')).' '.$monthStart->year;

            if (in_array($ym, $existingMonths, true) || in_array(mb_strtolower($title), $existingTitles, true)) {
                continue;
            }

            self::query()->create([
                'student_id' => $student->id,
                'title' => $title,
                'period_type' => $periodType,
                'due_date' => $monthStart->toDateString(),
                'amount' => $amount,
                'status' => 'BELUM',
                'notes' => 'Tagihan otomatis periode PKL',
            ]);

            $existingMonths[] = $ym;
            $existingTitles[] = mb_strtolower($title);
            $created++;
        }

        return $created;
    }

    public static function syncAllMonthlyBills(): int
    {
        $students = Student::query()
            ->whereIn('status', ['APPROVED', 'COMPLETED'])
            ->whereNotNull('start_date')
            ->whereNotNull('end_date')
            ->get();

        $totalCreated = 0;
        foreach ($students as $student) {
            $totalCreated += self::syncMonthlyBillsForStudent($student);
        }

        return $totalCreated;
    }
}
