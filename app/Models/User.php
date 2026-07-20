<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'email',
        'username',
        'password',
        'first_name',
        'last_name',
        'phone_number',
        'image',
        'is_admin',
        'is_staff',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'is_staff' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function getProfileImageUrlAttribute(): string
    {
        if (!empty($this->image) && Storage::disk('r2')->exists($this->image)) {
            return Storage::disk('r2')->url($this->image);
        }

        return asset('images/logo/logo.png');
    }

    public function getNameAttribute($value): string
    {
        if (!empty($value)) {
            return $value;
        }

        $parts = array_filter([$this->first_name, $this->last_name]);

        return trim(implode(' ', $parts));
    }

    public function setNameAttribute($value): void
    {
        $this->attributes['name'] = $value;

        $fullName = trim((string) $value);

        if ($fullName === '') {
            $this->attributes['first_name'] = '';
            $this->attributes['last_name'] = '';
            return;
        }

        $nameParts = preg_split('/\s+/', $fullName, 2);
        $this->attributes['first_name'] = $nameParts[0] ?? '';
        $this->attributes['last_name'] = $nameParts[1] ?? '';
    }
}
