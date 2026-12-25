<?php

namespace Database\Factories;

use App\Models\Pembayaran;
use App\Models\Rental;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pembayaran>
 */
class PembayaranFactory extends Factory
{
    public function definition(): array
    {
        return [
            'transaksi_penyewaan_id' => Rental::factory(),
            'metode' => Pembayaran::METODE_QRIS,
            'status' => Pembayaran::STATUS_PENDING,
            'jumlah' => 500000,
            'midtrans_order_id' => null,
            'midtrans_transaction_id' => null,
            'midtrans_payment_type' => null,
            'midtrans_status' => null,
            'snap_token' => null,
            'snap_redirect_url' => null,
            'kedaluwarsa_pada' => null,
            'dibayar_pada' => null,
            'dikonfirmasi_oleh' => null,
            'payload_webhook' => null,
        ];
    }
}
