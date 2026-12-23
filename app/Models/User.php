<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['name', 'email', 'password', 'role', 'phone', 'avatar'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function student(): HasOne
    {
        return $this->hasOne(Student::class);
    }

    public function mentor(): HasOne
    {
        return $this->hasOne(Mentor::class);
    }

    public function getAvatarUrlAttribute(): string
    {
        $presets = ['male_1', 'male_2', 'male_3', 'male_4', 'female_1', 'female_2', 'female_3', 'female_4'];
        $raw = trim((string) ($this->avatar ?? ''));

        if ($raw !== '' && in_array($raw, $presets, true)) {
            $relative = 'avatars/'.$raw.'.svg';
        } elseif ($raw !== '') {
            $relative = 'storage/'.ltrim($raw, '/');
        } else {
            $isFemale = in_array(strtoupper((string) $this->student?->gender), ['P', 'PEREMPUAN'], true);
            $defaultPreset = $isFemale ? 'female_1' : 'male_1';
            $relative = 'avatars/'.$defaultPreset.'.svg';
        }

        if (app()->runningInConsole() || ! request()) {
            return asset($relative);
        }

        return rtrim(request()->getSchemeAndHttpHost(), '/').'/'.$relative;
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isMentor(): bool
    {
        return $this->role === 'mentor';
    }

    public function isStudent(): bool
    {
        return $this->role === 'siswa';
    }
}
