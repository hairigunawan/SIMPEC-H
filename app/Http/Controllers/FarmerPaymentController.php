<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Rental;
use App\Models\User;
use App\Services\MidtransSnap;
use App\Services\PembayaranService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use RuntimeException;
use Symfony\Component\HttpKernel\Exception\HttpException;

class FarmerPaymentController extends Controller
{
    public function __construct(
        private readonly MidtransSnap $midtrans,
        private readonly PembayaranService $pembayaran,
    ) {}

    public function store(Request $request, Rental $rental): RedirectResponse
    {
        $farmer = $request->user();

        abort_unless(
            $farmer instanceof User
            && $farmer->peran === User::ROLE_FARMER
            && $farmer->aktif,
            403,
        );
        abort_unless($rental->petani_id === $farmer->id, 403);

        if ($rental->status_pembayaran === Rental::PAYMENT_PAID) {
            return redirect()->route('dashboard')->with('status', 'Penyewaan ini sudah lunas.');
        }

        if (! $this->midtrans->isConfigured()) {
            return redirect()->route('dashboard')->withErrors([
                'payment' => 'Pembayaran online belum dikonfigurasi. Silakan hubungi pengawas.',
            ]);
        }

        $this->pembayaran->ensureVerifikasiDikonfirmasi($rental);

        $orderId = $this->midtrans->orderIdFor($rental);

        try {
            $transaction = $this->midtrans->createTransaction($rental, $orderId);
        } catch (RuntimeException $exception) {
            report($exception);

            return redirect()->route('dashboard')->withErrors([
                'payment' => 'Gagal membuat transaksi pembayaran. Silakan coba lagi.',
            ]);
        }

        try {
            $this->pembayaran->createPending(
                $rental,
                Pembayaran::METODE_QRIS,
                $orderId,
                $transaction['token'],
                $transaction['redirect_url'],
                now()->addDay(),
            );
        } catch (\Throwable $exception) {
            if ($exception instanceof HttpException) {
                throw $exception;
            }

            report($exception);

            return back()->withInput()->withErrors([
                'payment' => 'Gagal mencatat pembayaran. Silakan coba lagi.',
            ]);
        }

        return redirect()->away($transaction['redirect_url']);
    }
}
