<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Services\MidtransSnap;
use App\Services\PembayaranService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use RuntimeException;

class MidtransWebhookController extends Controller
{
    public function __construct(
        private readonly MidtransSnap $midtrans,
        private readonly PembayaranService $pembayaran,
    ) {}

    public function receive(Request $request): JsonResponse
    {
        if (! $this->midtrans->isConfigured()) {
            throw new RuntimeException('Midtrans server key is not configured.');
        }

        $validated = $request->validate([
            'order_id' => ['required', 'string', 'max:64'],
            'status_code' => ['required', 'string', 'max:3'],
            'gross_amount' => ['required', 'string', 'max:20'],
            'signature_key' => ['required', 'string', 'max:128'],
            'transaction_status' => ['required', 'string', 'max:32'],
            'fraud_status' => ['nullable', 'string', 'max:32'],
            'transaction_id' => ['nullable', 'string', 'max:64'],
            'payment_type' => ['nullable', 'string', 'max:32'],
        ]);

        if (! $this->midtrans->hasValidSignature($validated)) {
            return response()->json(['status' => false, 'message' => 'Invalid signature.'], 403);
        }

        $payment = Pembayaran::query()->where('midtrans_order_id', $validated['order_id'])->first();

        if (! $payment) {
            return response()->json(['status' => true, 'message' => 'Unknown order ignored.']);
        }

        if ((int) round((float) $validated['gross_amount']) !== (int) $payment->jumlah) {
            return response()->json(['status' => false, 'message' => 'Amount mismatch.'], 422);
        }

        $paymentStatus = $this->midtrans->mapPaymentStatus(
            $validated['transaction_status'],
            $validated['fraud_status'] ?? null,
        );

        $payload = array_merge($validated, [
            'midtrans_transaction_id' => $validated['transaction_id'] ?? null,
            'midtrans_payment_type' => $validated['payment_type'] ?? null,
            'midtrans_status' => $validated['transaction_status'],
        ]);

        $this->pembayaran->handleNotification($payment, $paymentStatus, $payload);

        return response()->json(['status' => true]);
    }
}
