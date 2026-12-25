<?php

namespace App\Services;

use App\Jobs\SendPaymentPaidWhatsApp;
use App\Models\DistribusiDana;
use App\Models\Pembayaran;
use App\Models\Rental;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class PembayaranService
{
    public const STATUS_VERIFIKASI_DIKONFIRMASI = [
        Rental::STATUS_VERIFIKASI_KONFIRMASI_PETANI,
        Rental::STATUS_VERIFIKASI_KONFIRMASI_LANGSUNG,
    ];

    public function createPending(
        Rental $rental,
        string $metode,
        string $orderId,
        string $snapToken,
        string $redirectUrl,
        Carbon $expiresAt
    ): Pembayaran {
        $this->ensureVerifikasiDikonfirmasi($rental);

        return DB::transaction(function () use ($rental, $metode, $orderId, $snapToken, $redirectUrl, $expiresAt): Pembayaran {
            $locked = Rental::query()->whereKey($rental->id)->lockForUpdate()->firstOrFail();

            abort_unless($locked->status_pembayaran !== Rental::PAYMENT_PAID, 409, 'Penyewaan sudah lunas.');

            $existing = Pembayaran::query()
                ->where('transaksi_penyewaan_id', $locked->id)
                ->whereIn('status', [Pembayaran::STATUS_PENDING, Pembayaran::STATUS_PAID])
                ->exists();

            abort_unless(! $existing, 409, 'Masih ada pembayaran aktif untuk penyewaan ini.');

            return Pembayaran::query()->create([
                'transaksi_penyewaan_id' => $locked->id,
                'metode' => $metode,
                'status' => Pembayaran::STATUS_PENDING,
                'jumlah' => (int) $locked->total_biaya,
                'midtrans_order_id' => $orderId,
                'snap_token' => $snapToken,
                'snap_redirect_url' => $redirectUrl,
                'kedaluwarsa_pada' => $expiresAt,
            ]);
        });
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function markPaidFromWebhook(Pembayaran $payment, array $payload): Pembayaran
    {
        return $this->markPaid($payment, null, $payload);
    }

    public function markPaidCash(Pembayaran $payment, User $confirmedBy): Pembayaran
    {
        return $this->markPaid($payment, $confirmedBy, null);
    }

    public function handleNotification(Pembayaran $payment, ?string $paymentStatus, array $payload): void
    {
        if ($paymentStatus === Pembayaran::STATUS_PAID) {
            $this->markPaidFromWebhook($payment, $payload);

            return;
        }

        DB::transaction(function () use ($payment, $paymentStatus, $payload) {
            $locked = Pembayaran::query()->whereKey($payment->id)->lockForUpdate()->firstOrFail();

            if ($locked->status === Pembayaran::STATUS_PAID) {
                return;
            }

            $locked->update([
                'status' => $paymentStatus,
                'payload_webhook' => $payload,
                'midtrans_status' => $payload['midtrans_status'] ?? $locked->midtrans_status,
                'midtrans_transaction_id' => $payload['midtrans_transaction_id'] ?? $locked->midtrans_transaction_id,
                'midtrans_payment_type' => $payload['midtrans_payment_type'] ?? $locked->midtrans_payment_type,
            ]);
        });
    }

    /**
     * @param  array<string, mixed>|null  $payload
     */
    private function markPaid(Pembayaran $payment, ?User $confirmedBy, ?array $payload): Pembayaran
    {
        $justPaid = false;

        $locked = DB::transaction(function () use ($payment, $confirmedBy, $payload, &$justPaid): Pembayaran {
            $record = Pembayaran::query()->whereKey($payment->id)->lockForUpdate()->firstOrFail();

            abort_unless($record->transaksi_penyewaan_id === $payment->transaksi_penyewaan_id, 409);

            if ($record->status === Pembayaran::STATUS_PAID) {
                return $record->refresh();
            }

            $justPaid = true;

            $record->update([
                'status' => Pembayaran::STATUS_PAID,
                'dibayar_pada' => now(),
                'dikonfirmasi_oleh' => $confirmedBy?->id,
                'payload_webhook' => $payload,
                'midtrans_status' => $payload['midtrans_status'] ?? $record->midtrans_status,
                'midtrans_transaction_id' => $payload['midtrans_transaction_id'] ?? $record->midtrans_transaction_id,
                'midtrans_payment_type' => $payload['midtrans_payment_type'] ?? $record->midtrans_payment_type,
            ]);

            $rental = Rental::query()->whereKey($record->transaksi_penyewaan_id)->lockForUpdate()->firstOrFail();
            abort_unless($rental->status_pembayaran !== Rental::PAYMENT_PAID, 409, 'Penyewaan sudah lunas.');

            $rental->update([
                'status_pembayaran' => Rental::PAYMENT_PAID,
                'dibayar_pada' => now(),
                'dibayar_oleh' => $confirmedBy?->id,
            ]);

            $this->ensureDistribusiDana($rental, $record->jumlah);

            return $record->refresh();
        });

        if ($justPaid) {
            $this->dispatchPaymentPaidNotification($locked);
        }

        return $locked->refresh();
    }

    private function dispatchPaymentPaidNotification(Pembayaran $payment): void
    {
        $rental = $payment->transaksi;
        $farmer = $rental->farmer;

        if (! filled($farmer->no_hp)) {
            return;
        }

        SendPaymentPaidWhatsApp::dispatch(
            $farmer->no_hp,
            'Pembayaran penyewaan SIMPEC-H Anda telah tercatat lunas. Terima kasih.'
        );
    }

    public function ensureVerifikasiDikonfirmasi(Rental $rental): void
    {
        abort_unless(
            in_array($rental->status_verifikasi, self::STATUS_VERIFIKASI_DIKONFIRMASI, true),
            409,
            'Karung penyewaan harus diverifikasi sebelum pembayaran dibuat.'
        );
    }

    private function ensureDistribusiDana(Rental $rental, int $jumlah): void
    {
        if (DistribusiDana::query()->where('transaksi_penyewaan_id', $rental->id)->exists()) {
            return;
        }

        DistribusiDana::query()->create([
            'transaksi_penyewaan_id' => $rental->id,
            'jumlah_karung' => (int) $rental->jumlah_karung,
            'bagian_pengawas' => (int) $rental->bagian_pengawas * (int) $rental->jumlah_karung,
            'bagian_operator' => (int) $rental->bagian_operator * (int) $rental->jumlah_karung,
            'bagian_pembantu' => (int) $rental->bagian_pembantu * (int) $rental->jumlah_karung,
            'bagian_kas_desa' => (int) $rental->bagian_kas_desa * (int) $rental->jumlah_karung,
            'pengawas_id' => $rental->pengawas_id,
            'operator_id' => $rental->operator_id,
            'pembantu_id' => $rental->pembantu_id,
        ]);
    }
}
