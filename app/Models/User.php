<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'nama_lengkap',
    'nik',
    'no_hp',
    'desa',
    'role',
    'is_active',
    'no_hp_verified_at',
    'wa_otp_consent_at',
    'latitude',
    'longitude',
    'email',
    'password',
])]
#[Hidden(['password', 'remember_token', 'nik', 'no_hp', 'latitude', 'longitude'])]
class User extends Authenticatable
{
    public const ROLE_ADMIN = 'admin';

    public const ROLE_SUPERVISOR = 'pengawas';

    public const ROLE_OPERATOR = 'operator';

    public const ROLE_HELPER = 'pembantu_operator';

    public const ROLE_FARMER = 'petani';

    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public function farmerRentals(): HasMany
    {
        return $this->hasMany(Rental::class, 'farmer_id');
    }

    public function supervisedRentals(): HasMany
    {
        return $this->hasMany(Rental::class, 'supervisor_id');
    }

    public function operatedRentals(): HasMany
    {
        return $this->hasMany(Rental::class, 'operator_id');
    }

    public function assistedRentals(): HasMany
    {
        return $this->hasMany(Rental::class, 'helper_id');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'no_hp_verified_at' => 'datetime',
            'wa_otp_consent_at' => 'datetime',
            'is_active' => 'boolean',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'password' => 'hashed',
        ];
    }
}
