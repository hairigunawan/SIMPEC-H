<?php

namespace App\Models;

use App\Enums\PengajuanStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class HarvestRequest extends Model
{
    use HasFactory;

    protected $table = 'pengajuan_penyewaan';

    public const STATUS_PENDING = PengajuanStatus::Pending->value;

    public const STATUS_DISETUJUI = PengajuanStatus::Disetujui->value;

    public const STATUS_DITOLAK = PengajuanStatus::Ditolak->value;

    public const STATUS_SELESAI = PengajuanStatus::Selesai->value;

    public const STATUS_DIBATALKAN = PengajuanStatus::Dibatalkan->value;

    public const STATUS_SCHEDULED = PengajuanStatus::Disetujui->value;

    public const STATUS_COMPLETED = PengajuanStatus::Selesai->value;

    public const STATUS_APPROVED = PengajuanStatus::Disetujui->value;

    public const STATUS_REJECTED = PengajuanStatus::Ditolak->value;

    public const ACTIVE_STATUSES = [
        PengajuanStatus::Pending,
        PengajuanStatus::Disetujui,
    ];

    protected $fillable = [
        'petani_id',
        'lahan_id',
        'desa',
        'jarak_km',
        'durasi_menit',
        'tanggal_diinginkan',
        'perkiraan_kg',
        'perkiraan_jumlah_karung',
        'catatan',
        'status',
        'pengawas_id',
        'operator_id',
        'pembantu_id',
        'alat_id',
        'dijadwalkan_pada',
        'disepakati_pada',
        'catatan_keputusan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_diinginkan' => 'date',
            'jarak_km' => 'decimal:2',
            'durasi_menit' => 'integer',
            'perkiraan_kg' => 'decimal:2',
            'dijadwalkan_pada' => 'datetime',
            'disepakati_pada' => 'datetime',
            'status' => PengajuanStatus::class,
        ];
    }

    public function farmer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petani_id');
    }

    public function lahan(): BelongsTo
    {
        return $this->belongsTo(Lahan::class, 'lahan_id');
    }

    public function supervisor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pengawas_id');
    }

    public function operator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'operator_id');
    }

    public function helper(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pembantu_id');
    }

    public function machine(): BelongsTo
    {
        return $this->belongsTo(Machine::class, 'alat_id');
    }

    public function rental(): HasOne
    {
        return $this->hasOne(Rental::class, 'pengajuan_penyewaan_id');
    }
}
