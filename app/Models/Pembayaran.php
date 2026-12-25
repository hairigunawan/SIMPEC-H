<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayaran';

    public const METODE_QRIS = 'qris';

    public const METODE_VA = 'va';

    public const METODE_TUNAI = 'tunai';

    public const STATUS_PENDING = 'pending';

    public const STATUS_PAID = 'paid';

    public const STATUS_EXPIRED = 'expired';

    public const STATUS_FAILED = 'failed';

    public const STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'transaksi_penyewaan_id',
        'metode',
        'status',
        'jumlah',
        'biaya_midtrans',
        'midtrans_order_id',
        'midtrans_transaction_id',
        'midtrans_payment_type',
        'midtrans_status',
        'snap_token',
        'snap_redirect_url',
        'kedaluwarsa_pada',
        'dibayar_pada',
        'dikonfirmasi_oleh',
        'payload_webhook',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'integer',
            'biaya_midtrans' => 'integer',
            'kedaluwarsa_pada' => 'datetime',
            'dibayar_pada' => 'datetime',
            'payload_webhook' => 'array',
        ];
    }

    public function transaksi(): BelongsTo
    {
        return $this->belongsTo(Rental::class, 'transaksi_penyewaan_id');
    }

    public function konfirmasiOleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dikonfirmasi_oleh');
    }
}
