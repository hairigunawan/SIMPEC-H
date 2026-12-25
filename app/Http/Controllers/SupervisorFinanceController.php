<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SupervisorFinanceController extends Controller
{
    public function index(Request $request): View
    {
        $supervisor = $request->user();
        abort_unless($supervisor instanceof User, 403);

        $tab = $request->validate([
            'tab' => ['nullable', 'in:all,pending,paid,overdue,share'],
        ])['tab'] ?? 'all';

        $rentals = Rental::query()
            ->with(['farmer', 'tariff', 'supervisor', 'operator', 'helper'])
            ->where('pengawas_id', $supervisor->id);

        if ($tab === 'pending') {
            $rentals->where('status_pembayaran', Rental::PAYMENT_UNPAID);
        } elseif ($tab === 'paid') {
            $rentals->where('status_pembayaran', Rental::PAYMENT_PAID);
        } elseif ($tab === 'overdue') {
            $rentals->where('status_pembayaran', Rental::PAYMENT_UNPAID)
                ->whereDate('tanggal_panen', '<=', now()->subDays(30));
        }

        $shareRows = $tab === 'share'
            ? $rentals->clone()->where('status_pembayaran', Rental::PAYMENT_PAID)->get()->map(function (Rental $rental): array {
                $tariff = $rental->tariff;

                return [
                    'rental' => $rental,
                    'bagian_pengawas' => (int) ($tariff?->bagian_pengawas ?? 0) * $rental->jumlah_karung,
                    'bagian_operator' => (int) ($tariff?->bagian_operator ?? 0) * $rental->jumlah_karung,
                    'bagian_pembantu' => (int) ($tariff?->bagian_pembantu ?? 0) * $rental->jumlah_karung,
                ];
            })
            : collect();

        return view('supervisor.finance.index', [
            'tab' => $tab,
            'rentals' => $rentals->latest('tanggal_panen')->latest('id')->paginate(20)->withQueryString(),
            'shareRows' => $shareRows,
            'summary' => [
                'pending' => Rental::query()->where('pengawas_id', $supervisor->id)->where('status_pembayaran', Rental::PAYMENT_UNPAID)->sum('total_biaya'),
                'paid' => Rental::query()->where('pengawas_id', $supervisor->id)->where('status_pembayaran', Rental::PAYMENT_PAID)->sum('total_biaya'),
                'overdue' => Rental::query()->where('pengawas_id', $supervisor->id)->where('status_pembayaran', Rental::PAYMENT_UNPAID)->whereDate('tanggal_panen', '<=', now()->subDays(30))->sum('total_biaya'),
            ],
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $supervisor = $request->user();
        abort_unless($supervisor instanceof User, 403);

        $rentals = Rental::query()
            ->with(['farmer'])
            ->where('pengawas_id', $supervisor->id)
            ->latest('tanggal_panen')
            ->get();

        return response()->streamDownload(function () use ($rentals): void {
            $output = fopen('php://output', 'wb');
            fputcsv($output, ['Tanggal', 'Petani', 'Desa', 'Karung', 'Tarif', 'Total', 'Status']);
            foreach ($rentals as $rental) {
                fputcsv($output, [
                    $rental->tanggal_panen->toDateString(),
                    $rental->farmer->nama_lengkap,
                    $rental->desa,
                    $rental->jumlah_karung,
                    $rental->harga_per_karung,
                    $rental->total_biaya,
                    $rental->status_pembayaran,
                ]);
            }
            fclose($output);
        }, 'laporan-keuangan-pengawas.csv');
    }
}
