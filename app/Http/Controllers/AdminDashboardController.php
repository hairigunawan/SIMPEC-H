<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $admin = $request->user();

        abort_unless($admin instanceof User, 403);

        $filters = $request->validate([
            'year' => ['nullable', 'integer', 'between:2000,'.now()->year],
            'search' => ['nullable', 'string', 'max:100'],
        ]);
        $year = (int) ($filters['year'] ?? now()->year);
        $periodStart = Carbon::create($year, 1, 1)->startOfDay();
        $periodEnd = $year === now()->year
            ? now()->endOfDay()
            : $periodStart->copy()->endOfYear();
        $previousPeriodStart = $periodStart->copy()->subYear();
        $previousPeriodEnd = $previousPeriodStart->copy()->endOfYear();

        $metrics = $this->periodMetrics($periodStart, $periodEnd);
        $previousMetrics = $this->periodMetrics($previousPeriodStart, $previousPeriodEnd);
        $chartData = $this->dailyHarvestData($periodStart, $periodEnd);
        $search = trim($filters['search'] ?? '');
        $numericSearch = preg_match('/^(?:SWH-)?0*(\d+)$/i', $search, $matches) === 1
            ? (int) $matches[1]
            : null;

        $recentRentals = Rental::query()
            ->with('farmer')
            ->whereBetween('tanggal_panen', [$periodStart->toDateString(), $periodEnd->toDateString()])
            ->when($search !== '', function (Builder $query) use ($numericSearch, $search): void {
                $query->where(function (Builder $query) use ($numericSearch, $search): void {
                    $query->where('desa', 'like', '%'.$search.'%')
                        ->orWhereHas('farmer', fn (Builder $farmerQuery) => $farmerQuery
                            ->where('nama_lengkap', 'like', '%'.$search.'%')
                            ->orWhere('desa', 'like', '%'.$search.'%'));

                    if ($numericSearch !== null) {
                        $query->orWhere('id', $numericSearch);
                    }
                });
            })
            ->latest('tanggal_panen')
            ->latest('id')
            ->limit(10)
            ->get();

        return view('dashboard.admin', [
            'admin' => $admin,
            'year' => $year,
            'yearOptions' => range(now()->year, 2000),
            'periodLabel' => $periodStart->locale('id')->translatedFormat('j M Y')
                .' – '.$periodEnd->locale('id')->translatedFormat('j M Y'),
            'metrics' => $metrics,
            'previousMetrics' => $previousMetrics,
            'kpis' => [
                'transactions' => $this->comparison(
                    $metrics['transactions'],
                    $previousMetrics['transactions'],
                    'transaksi',
                ),
                'bags' => $this->comparison($metrics['bags'], $previousMetrics['bags'], 'karung'),
                'pending_payments' => $this->comparison(
                    $metrics['pending_payments'],
                    $previousMetrics['pending_payments'],
                    'pembayaran',
                    lowerIsBetter: true,
                ),
                'paid_payments' => $this->comparison(
                    $metrics['paid_payments'],
                    $previousMetrics['paid_payments'],
                    'pembayaran',
                ),
                'cash_balance' => [
                    'value' => 'Belum tersedia',
                    'change' => null,
                    'comparison' => 'Data saldo kas dan pengeluaran belum dicatat',
                    'trend' => 'neutral',
                    'footer_note' => 'Perlu pencatatan kas desa',
                ],
            ],
            'chartData' => $chartData,
            'recentRentals' => $recentRentals,
            'search' => $search,
        ]);
    }

    /**
     * @return array{
     *     transactions: int,
     *     bags: int,
     *     pending_payments: int,
     *     paid_payments: int,
     *     failed_or_expired: int
     * }
     */
    private function periodMetrics(Carbon $start, Carbon $end): array
    {
        $metrics = Rental::query()
            ->whereBetween('tanggal_panen', [$start->toDateString(), $end->toDateString()])
            ->selectRaw(
                'COUNT(*) AS transactions,
                COALESCE(SUM(jumlah_karung), 0) AS bags,
                COALESCE(SUM(CASE WHEN status_pembayaran = ? THEN 1 ELSE 0 END), 0) AS pending_payments,
                COALESCE(SUM(CASE WHEN status_pembayaran = ? THEN 1 ELSE 0 END), 0) AS paid_payments,
                COALESCE(SUM(CASE WHEN status_pembayaran IN (?, ?) THEN 1 ELSE 0 END), 0) AS failed_or_expired',
                [
                    Rental::PAYMENT_UNPAID,
                    Rental::PAYMENT_PAID,
                    Rental::PAYMENT_FAILED,
                    Rental::PAYMENT_EXPIRED,
                ],
            )
            ->first();

        return [
            'transactions' => (int) $metrics->transactions,
            'bags' => (int) $metrics->bags,
            'pending_payments' => (int) $metrics->pending_payments,
            'paid_payments' => (int) $metrics->paid_payments,
            'failed_or_expired' => (int) $metrics->failed_or_expired,
        ];
    }

    /**
     * @return array<int, array{date: string, iso: string, bags: int, transactions: int, total_biaya: int}>
     */
    private function dailyHarvestData(Carbon $start, Carbon $end): array
    {
        $dailyTotals = Rental::query()
            ->whereBetween('tanggal_panen', [$start->toDateString(), $end->toDateString()])
            ->select('tanggal_panen')
            ->selectRaw('COUNT(*) AS transactions, COALESCE(SUM(jumlah_karung), 0) AS bags, COALESCE(SUM(total_biaya), 0) AS total_biaya')
            ->groupBy('tanggal_panen')
            ->get()
            ->keyBy(fn (Rental $rental): string => $rental->tanggal_panen->toDateString());

        return collect(CarbonPeriod::create($start, '1 day', $end))
            ->map(function (Carbon $date) use ($dailyTotals): array {
                $totals = $dailyTotals->get($date->toDateString());

                return [
                    'date' => $date->copy()->locale('id')->translatedFormat('j M Y'),
                    'iso' => $date->toDateString(),
                    'bags' => (int) ($totals->bags ?? 0),
                    'transactions' => (int) ($totals->transactions ?? 0),
                    'total_biaya' => (int) ($totals->total_biaya ?? 0),
                ];
            })
            ->all();
    }

    /**
     * @return array{value: string, change: ?string, comparison: string, trend: string, footer_note: string}
     */
    private function comparison(int $current, int $previous, string $unit, bool $lowerIsBetter = false): array
    {
        $difference = $current - $previous;
        $percentage = $previous === 0
            ? null
            : round(($difference / $previous) * 100, 1);
        $isImproved = $lowerIsBetter ? $difference < 0 : $difference > 0;
        $trend = $difference === 0
            ? 'neutral'
            : ($isImproved ? 'up' : 'down');

        return [
            'value' => number_format($current, 0, ',', '.'),
            'change' => $percentage === null
                ? null
                : (($percentage > 0 ? '+' : '').number_format($percentage, 1, ',', '.').'%'),
            'comparison' => number_format(abs($difference), 0, ',', '.').' '.$unit,
            'trend' => $trend,
            'footer_note' => 'dari periode sebelumnya',
        ];
    }
}
