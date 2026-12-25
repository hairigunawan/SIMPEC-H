<?php

namespace App\Models;

use Database\Factories\VillageTariffFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VillageTariff extends Model
{
    /** @use HasFactory<VillageTariffFactory> */
    use HasFactory;

    protected $table = 'tarif_desa';

    protected $fillable = [
        'desa',
        'harga_per_karung',
        'bagian_pengawas',
        'bagian_operator',
        'bagian_pembantu',
        'berlaku_mulai',
        'dibuat_oleh',
    ];

    protected function casts(): array
    {
        return [
            'berlaku_mulai' => 'date',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }
}
