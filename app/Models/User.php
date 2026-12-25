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
    'alamat',
    'peran',
    'aktif',
    'no_hp_terverifikasi_pada',
    'persetujuan_otp_wa_pada',
    'lintang',
    'bujur',
    'email',
    'password',
])]
#[Hidden(['password', 'remember_token', 'nik', 'no_hp', 'lintang', 'bujur'])]
class User extends Authenticatable
{
    public const ROLE_ADMIN = 'admin';

    public const ROLE_SUPERVISOR = 'pengawas';

    public const ROLE_OPERATOR = 'operator';

    public const ROLE_HELPER = 'pembantu_operator';

    public const ROLE_FARMER = 'petani';

    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $table = 'pengguna';

    public function farmerRentals(): HasMany
    {
        return $this->hasMany(Rental::class, 'petani_id');
    }

    public function supervisedRentals(): HasMany
    {
        return $this->hasMany(Rental::class, 'pengawas_id');
    }

    public function operatedRentals(): HasMany
    {
        return $this->hasMany(Rental::class, 'operator_id');
    }

    public function assistedRentals(): HasMany
    {
        return $this->hasMany(Rental::class, 'pembantu_id');
    }

    public function lahans(): HasMany
    {
        return $this->hasMany(Lahan::class, 'petani_id');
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
            'no_hp_terverifikasi_pada' => 'datetime',
            'persetujuan_otp_wa_pada' => 'datetime',
            'aktif' => 'boolean',
            'lintang' => 'decimal:8',
            'bujur' => 'decimal:8',
            'password' => 'hashed',
        ];
    }
}
