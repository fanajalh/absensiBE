<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentPayment extends Model
{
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
        return $this->proof_photo ? asset('storage/'.$this->proof_photo) : null;
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}
