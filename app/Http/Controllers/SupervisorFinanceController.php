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
            ->where('supervisor_id', $supervisor->id);

        if ($tab === 'pending') {
            $rentals->where('payment_status', Rental::PAYMENT_UNPAID);
        } elseif ($tab === 'paid') {
            $rentals->where('payment_status', Rental::PAYMENT_PAID);
        } elseif ($tab === 'overdue') {
            $rentals->where('payment_status', Rental::PAYMENT_UNPAID)
                ->whereDate('harvest_date', '<=', now()->subDays(30));
        }

        $shareRows = $tab === 'share'
            ? $rentals->clone()->where('payment_status', Rental::PAYMENT_PAID)->get()->map(function (Rental $rental): array {
                $tariff = $rental->tariff;

                return [
                    'rental' => $rental,
                    'supervisor_share' => (int) ($tariff?->supervisor_share ?? 0) * $rental->bag_count,
                    'operator_share' => (int) ($tariff?->operator_share ?? 0) * $rental->bag_count,
                    'helper_share' => (int) ($tariff?->helper_share ?? 0) * $rental->bag_count,
                ];
            })
            : collect();

        return view('supervisor.finance.index', [
            'tab' => $tab,
            'rentals' => $rentals->latest('harvest_date')->latest('id')->paginate(20)->withQueryString(),
            'shareRows' => $shareRows,
            'summary' => [
                'pending' => Rental::query()->where('supervisor_id', $supervisor->id)->where('payment_status', Rental::PAYMENT_UNPAID)->sum('total_amount'),
                'paid' => Rental::query()->where('supervisor_id', $supervisor->id)->where('payment_status', Rental::PAYMENT_PAID)->sum('total_amount'),
                'overdue' => Rental::query()->where('supervisor_id', $supervisor->id)->where('payment_status', Rental::PAYMENT_UNPAID)->whereDate('harvest_date', '<=', now()->subDays(30))->sum('total_amount'),
            ],
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $supervisor = $request->user();
        abort_unless($supervisor instanceof User, 403);

        $rentals = Rental::query()
            ->with(['farmer'])
            ->where('supervisor_id', $supervisor->id)
            ->latest('harvest_date')
            ->get();

        return response()->streamDownload(function () use ($rentals): void {
            $output = fopen('php://output', 'wb');
            fputcsv($output, ['Tanggal', 'Petani', 'Desa', 'Karung', 'Tarif', 'Total', 'Status']);
            foreach ($rentals as $rental) {
                fputcsv($output, [
                    $rental->harvest_date->toDateString(),
                    $rental->farmer->nama_lengkap,
                    $rental->village,
                    $rental->bag_count,
                    $rental->price_per_bag,
                    $rental->total_amount,
                    $rental->payment_status,
                ]);
            }
            fclose($output);
        }, 'laporan-keuangan-pengawas.csv');
    }
}
