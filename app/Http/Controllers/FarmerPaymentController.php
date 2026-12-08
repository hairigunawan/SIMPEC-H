<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use App\Models\User;
use App\Services\MidtransSnap;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use RuntimeException;

class FarmerPaymentController extends Controller
{
    public function __construct(private readonly MidtransSnap $midtrans) {}

    public function store(Request $request, Rental $rental): RedirectResponse
    {
        $farmer = $request->user();

        abort_unless(
            $farmer instanceof User
            && $farmer->role === User::ROLE_FARMER
            && $farmer->is_active,
            403,
        );
        abort_unless($rental->farmer_id === $farmer->id, 403);

        if ($rental->payment_status === Rental::PAYMENT_PAID) {
            return redirect()->route('dashboard')->with('status', 'Penyewaan ini sudah lunas.');
        }

        if (! $this->midtrans->isConfigured()) {
            return redirect()->route('dashboard')->withErrors([
                'payment' => 'Pembayaran online belum dikonfigurasi. Silakan hubungi pengawas.',
            ]);
        }

        $orderId = $this->midtrans->orderIdFor($rental);

        try {
            $transaction = $this->midtrans->createTransaction($rental, $orderId);
        } catch (RuntimeException $exception) {
            report($exception);

            return redirect()->route('dashboard')->withErrors([
                'payment' => 'Gagal membuat transaksi pembayaran. Silakan coba lagi.',
            ]);
        }

        $rental->update([
            'midtrans_order_id' => $orderId,
            'midtrans_status' => 'pending',
            'snap_token' => $transaction['token'],
            'snap_redirect_url' => $transaction['redirect_url'],
            'payment_expires_at' => now()->addDay(),
        ]);

        return redirect()->away($transaction['redirect_url']);
    }
}
