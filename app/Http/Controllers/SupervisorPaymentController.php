<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Rental;
use App\Models\User;
use App\Services\PembayaranService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SupervisorPaymentController extends Controller
{
    public function __construct(private readonly PembayaranService $pembayaran) {}

    public function index(Request $request): View
    {
        $supervisor = $request->user();
        abort_unless($supervisor instanceof User, 403);

        return view('supervisor.payments.index', [
            'rentals' => Rental::query()
                ->with(['farmer', 'machine', 'operator', 'helper'])
                ->where('pengawas_id', $supervisor->id)
                ->where('status_pembayaran', Rental::PAYMENT_UNPAID)
                ->orderBy('tanggal_panen')
                ->paginate(20),
        ]);
    }

    public function markPaid(Request $request, Rental $rental): RedirectResponse
    {
        $supervisor = $request->user();
        abort_unless($supervisor instanceof User, 403);
        abort_unless($rental->pengawas_id === $supervisor->id, 403);
        abort_unless($rental->status_pembayaran !== Rental::PAYMENT_PAID, 409, 'Penyewaan sudah lunas.');

        abort_unless(
            in_array($rental->status_verifikasi, [Rental::STATUS_VERIFIKASI_KONFIRMASI_PETANI, Rental::STATUS_VERIFIKASI_KONFIRMASI_LANGSUNG], true),
            409,
            'Karung penyewaan harus diverifikasi sebelum pembayaran tunai dicatat.'
        );

        DB::transaction(function () use ($rental, $supervisor): void {
            $locked = Rental::query()->whereKey($rental->id)->lockForUpdate()->firstOrFail();
            abort_unless($locked->status_pembayaran !== Rental::PAYMENT_PAID, 409, 'Penyewaan sudah lunas.');

            $payment = Pembayaran::query()->create([
                'transaksi_penyewaan_id' => $locked->id,
                'metode' => Pembayaran::METODE_TUNAI,
                'status' => Pembayaran::STATUS_PENDING,
                'jumlah' => (int) $locked->total_biaya,
                'dikonfirmasi_oleh' => $supervisor->id,
            ]);

            $this->pembayaran->markPaidCash($payment, $supervisor);
        });

        $target = $request->input('from') === 'finance'
            ? 'supervisor.finance.index'
            : 'supervisor.payments.index';

        $parameters = [];

        if ($target === 'supervisor.finance.index') {
            $tab = $request->input('tab');

            if (in_array($tab, ['all', 'pending', 'paid', 'overdue'], true) && $tab !== 'all') {
                $parameters['tab'] = $tab;
            }
        }

        return redirect()->route($target, $parameters)->with('status', 'Pembayaran tunai berhasil dicatat lunas.');
    }
}
