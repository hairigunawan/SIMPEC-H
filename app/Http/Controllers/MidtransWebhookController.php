<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use App\Services\MidtransSnap;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class MidtransWebhookController extends Controller
{
    public function __construct(private readonly MidtransSnap $midtrans) {}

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

        $rentalId = $this->midtrans->rentalIdFromOrderId($validated['order_id']);
        $rental = $rentalId !== null ? Rental::query()->find($rentalId) : null;

        if (! $rental) {
            return response()->json(['status' => true, 'message' => 'Unknown order ignored.']);
        }

        if ((int) round((float) $validated['gross_amount']) !== (int) $rental->total_amount) {
            return response()->json(['status' => false, 'message' => 'Amount mismatch.'], 422);
        }

        $paymentStatus = $this->midtrans->mapPaymentStatus(
            $validated['transaction_status'],
            $validated['fraud_status'] ?? null,
        );

        DB::transaction(function () use ($rental, $validated, $paymentStatus): void {
            $locked = Rental::query()->lockForUpdate()->find($rental->id);

            if (! $locked) {
                return;
            }

            $locked->midtrans_order_id = $validated['order_id'];
            $locked->midtrans_transaction_id = $validated['transaction_id'] ?? $locked->midtrans_transaction_id;
            $locked->midtrans_payment_type = $validated['payment_type'] ?? $locked->midtrans_payment_type;
            $locked->midtrans_status = $validated['transaction_status'];

            if ($paymentStatus === Rental::PAYMENT_PAID) {
                if ($locked->payment_status !== Rental::PAYMENT_PAID) {
                    $locked->payment_status = Rental::PAYMENT_PAID;
                    $locked->paid_at = $locked->paid_at ?? now();
                }
            } elseif ($paymentStatus !== null && $locked->payment_status !== Rental::PAYMENT_PAID) {
                $locked->payment_status = $paymentStatus;
            }

            $locked->save();
        });

        return response()->json(['status' => true]);
    }
}
