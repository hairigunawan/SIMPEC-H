<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SupervisorPaymentController extends Controller
{
    public function index(Request $request): View
    {
        $supervisor = $request->user();
        abort_unless($supervisor instanceof User, 403);

        return view('supervisor.payments.index', [
            'rentals' => Rental::query()
                ->with(['farmer', 'machine', 'operator', 'helper'])
                ->where('supervisor_id', $supervisor->id)
                ->where('payment_status', Rental::PAYMENT_UNPAID)
                ->orderBy('harvest_date')
                ->paginate(20),
        ]);
    }

    public function markPaid(Request $request, Rental $rental): RedirectResponse
    {
        $supervisor = $request->user();
        abort_unless($supervisor instanceof User, 403);

        $updated = Rental::query()
            ->whereKey($rental->id)
            ->where('supervisor_id', $supervisor->id)
            ->where('payment_status', Rental::PAYMENT_UNPAID)
            ->update([
                'payment_status' => Rental::PAYMENT_PAID,
                'paid_by' => $supervisor->id,
                'paid_at' => now(),
                'updated_at' => now(),
            ]);

        abort_unless($updated === 1, 409, 'Penyewaan sudah lunas atau telah diubah.');

        $target = $request->input('from') === 'finance'
            ? 'supervisor.finance.index'
            : 'supervisor.payments.index';

        return redirect()->route($target)->with('status', 'Pembayaran berhasil ditandai lunas.');
    }
}
