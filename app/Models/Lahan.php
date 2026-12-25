<?php

namespace App\Models;

use Database\Factories\LahanFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lahan extends Model
{
    /** @use HasFactory<LahanFactory> */
    use HasFactory;

    protected $table = 'lahan';

    protected $fillable = [
        'petani_id',
        'nama_lahan',
        'alamat_patokan',
        'desa',
        'lintang',
        'bujur',
        'luas_hektar',
        'diarsipkan_pada',
    ];

    protected function casts(): array
    {
        return [
            'lintang' => 'decimal:7',
            'bujur' => 'decimal:7',
            'luas_hektar' => 'decimal:2',
            'diarsipkan_pada' => 'datetime',
        ];
    }

    public function petani(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petani_id');
    }

    public function harvestRequests(): HasMany
    {
        return $this->hasMany(HarvestRequest::class, 'lahan_id');
    }

    public function rentals(): HasMany
    {
        return $this->hasMany(Rental::class, 'lahan_id');
    }
}
