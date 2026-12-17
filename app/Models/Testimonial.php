<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = ['name', 'school', 'major', 'quote', 'rating', 'photo', 'is_featured'];

    protected function casts(): array
    {
        return ['is_featured' => 'boolean', 'rating' => 'integer'];
    }

    public function getPhotoUrlAttribute(): ?string
    {
        return $this->photo ? asset('storage/'.$this->photo) : null;
    }
}
