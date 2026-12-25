<?php

namespace App\Models;

use App\Enums\TransaksiStatus;
use Database\Factories\RentalFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Rental extends Model
{
    /** @use HasFactory<RentalFactory> */
    use HasFactory;

    protected $table = 'transaksi_penyewaan';

    /**
     * Deprecated: digabung ke status_pembayaran dan akan dihapus setelah persetujuan.
     * status pembayaran: unpaid, paid, failed, expired (string, belum dikast ke enum).
     */
    public const STATUS_VERIFIKASI_MENUNGGU = 'menunggu';

    public const PAYMENT_UNPAID = 'unpaid';

    public const PAYMENT_PAID = 'paid';

    public const PAYMENT_FAILED = 'failed';

    public const PAYMENT_EXPIRED = 'expired';

    public const STATUS_MENUNGGU_VERIFIKASI = TransaksiStatus::MenungguVerifikasi->value;

    public const STATUS_MENUNGGU_PEMBAYARAN = TransaksiStatus::MenungguPembayaran->value;

    public const STATUS_LUNAS = TransaksiStatus::Lunas->value;

    public const STATUS_DIBATALKAN = TransaksiStatus::Dibatalkan->value;

    public const STATUS_ACTIVE = TransaksiStatus::MenungguVerifikasi->value;

    public const STATUS_COMPLETED = TransaksiStatus::Lunas->value;

    protected $fillable = [
        'pengajuan_penyewaan_id',
        'petani_id',
        'lahan_id',
        'tarif_desa_id',
        'pengawas_id',
        'operator_id',
        'pembantu_id',
        'alat_id',
        'dibuat_oleh',
        'desa',
        'tanggal_panen',
        'jumlah_karung',
        'harga_per_karung',
        'total_biaya',
        'bagian_pengawas',
        'bagian_operator',
        'bagian_pembantu',
        'bagian_kas_desa',
        'status_pembayaran',
        'status_verifikasi',
        'diverifikasi_pada',
        'diverifikasi_oleh',
        'catatan_sengketa',
        'status',
        'midtrans_order_id',
        'midtrans_transaction_id',
        'midtrans_payment_type',
        'midtrans_status',
        'snap_token',
        'snap_redirect_url',
        'kedaluwarsa_pembayaran_pada',
        'dibayar_oleh',
        'dibayar_pada',
        'selesai_pada',
        'bukti_foto',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_panen' => 'date',
            'dibayar_pada' => 'datetime',
            'selesai_pada' => 'datetime',
            'kedaluwarsa_pembayaran_pada' => 'datetime',
            'status' => TransaksiStatus::class,
        ];
    }

    public function harvestRequest(): BelongsTo
    {
        return $this->belongsTo(HarvestRequest::class, 'pengajuan_penyewaan_id');
    }

    public function farmer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petani_id');
    }

    public function lahan(): BelongsTo
    {
        return $this->belongsTo(Lahan::class, 'lahan_id');
    }

    public function tariff(): BelongsTo
    {
        return $this->belongsTo(VillageTariff::class, 'tarif_desa_id');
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

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    public function paymentVerifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibayar_oleh');
    }
}
