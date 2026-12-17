<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cashbook extends Model
{
    protected $fillable = ['date', 'type', 'category', 'description', 'amount'];

    protected function casts(): array
    {
        return ['date' => 'date', 'amount' => 'integer'];
    }
}
