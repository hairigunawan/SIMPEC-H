<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DistribusiDana extends Model
{
    use HasFactory;

    protected $table = 'distribusi_dana';

    protected $fillable = [
        'transaksi_penyewaan_id',
        'jumlah_karung',
        'bagian_pengawas',
        'bagian_operator',
        'bagian_pembantu',
        'bagian_kas_desa',
        'pengawas_id',
        'operator_id',
        'pembantu_id',
        'pengawas_diterima_pada',
        'operator_diterima_pada',
        'pembantu_diterima_pada',
        'kas_desa_diterima_pada',
        'kas_desa_dikonfirmasi_oleh',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_karung' => 'integer',
            'bagian_pengawas' => 'integer',
            'bagian_operator' => 'integer',
            'bagian_pembantu' => 'integer',
            'bagian_kas_desa' => 'integer',
            'pengawas_diterima_pada' => 'datetime',
            'operator_diterima_pada' => 'datetime',
            'pembantu_diterima_pada' => 'datetime',
            'kas_desa_diterima_pada' => 'datetime',
        ];
    }

    public function transaksi(): BelongsTo
    {
        return $this->belongsTo(Rental::class, 'transaksi_penyewaan_id');
    }

    public function pengawas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pengawas_id');
    }

    public function operator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'operator_id');
    }

    public function pembantu(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pembantu_id');
    }

    public function kasDesaDikonfirmasiOleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'kas_desa_dikonfirmasi_oleh');
    }

    public function totalBagian(): int
    {
        return (int) $this->bagian_pengawas
            + (int) $this->bagian_operator
            + (int) $this->bagian_pembantu
            + (int) $this->bagian_kas_desa;
    }

    public function isKonfirmasiLengkap(): bool
    {
        return filled($this->pengawas_diterima_pada)
            && filled($this->operator_diterima_pada)
            && filled($this->pembantu_diterima_pada)
            && filled($this->kas_desa_diterima_pada);
    }
}
