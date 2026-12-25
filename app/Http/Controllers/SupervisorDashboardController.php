<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\HarvestRequest;
use App\Models\Rental;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class SupervisorDashboardController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request): View
    {
        $supervisor = $request->user();
        abort_unless($supervisor instanceof User, 403);

        $seasonYear = (int) now()->year;
        $search = trim((string) $request->query('search', ''));

        $seasonRentals = Rental::query()
            ->where('pengawas_id', $supervisor->id)
            ->whereYear('tanggal_panen', $seasonYear);

        $pendingCount = (int) Rental::query()
            ->where('pengawas_id', $supervisor->id)
            ->where('status_pembayaran', Rental::PAYMENT_UNPAID)
            ->count();

        $pendingHarvestCount = (int) HarvestRequest::query()
            ->where('status', HarvestRequest::STATUS_PENDING)
            ->count();

        $todayScheduled = HarvestRequest::query()
            ->where('pengawas_id', $supervisor->id)
            ->where('status', HarvestRequest::STATUS_SCHEDULED)
            ->whereDate('dijadwalkan_pada', today())
            ->exists();

        $unpaidAmount = (int) Rental::query()
            ->where('pengawas_id', $supervisor->id)
            ->where('status_pembayaran', Rental::PAYMENT_UNPAID)
            ->sum('total_biaya');

        $seasonPaidAmount = (int) (clone $seasonRentals)
            ->where('status_pembayaran', Rental::PAYMENT_PAID)
            ->sum('total_biaya');

        $seasonBags = (int) (clone $seasonRentals)->sum('jumlah_karung');

        $villageCash = (clone $seasonRentals)
            ->where('status_pembayaran', Rental::PAYMENT_PAID)
            ->with('tariff')
            ->get()
            ->sum(function (Rental $rental): int {
                $tariff = $rental->tariff;

                if ($tariff === null) {
                    return 0;
                }

                $villageSharePerBag = (int) $rental->harga_per_karung
                    - (int) $tariff->bagian_pengawas
                    - (int) $tariff->bagian_operator
                    - (int) $tariff->bagian_pembantu;

                return max(0, $villageSharePerBag) * (int) $rental->jumlah_karung;
            });

        $weeklyRows = (clone $seasonRentals)
            ->get(['tanggal_panen', 'jumlah_karung'])
            ->groupBy(fn (Rental $rental): string => $rental->tanggal_panen->copy()->startOfWeek()->toDateString())
            ->map(function ($group, string $weekStart): array {
                $start = Carbon::parse($weekStart);

                return [
                    'label' => $start->locale('id')->translatedFormat('j M'),
                    'bags' => (int) $group->sum('jumlah_karung'),
                    'current' => $start->isSameWeek(now()),
                ];
            })
            ->sortKeys()
            ->values()
            ->all();

        $upcomingHarvest = HarvestRequest::query()
            ->with('farmer')
            ->where('pengawas_id', $supervisor->id)
            ->where('status', HarvestRequest::STATUS_SCHEDULED)
            ->where('dijadwalkan_pada', '>=', now())
            ->orderBy('dijadwalkan_pada')
            ->first();

        $completeHarvest = HarvestRequest::query()
            ->with(['farmer', 'operator', 'helper', 'machine'])
            ->where('pengawas_id', $supervisor->id)
            ->where('status', HarvestRequest::STATUS_SCHEDULED)
            ->orderBy('dijadwalkan_pada')
            ->orderBy('id')
            ->first();

        $pendingRentalsQuery = Rental::query()
            ->with('farmer')
            ->where('pengawas_id', $supervisor->id)
            ->where('status_pembayaran', Rental::PAYMENT_UNPAID)
            ->orderBy('tanggal_panen')
            ->orderBy('id');

        if ($search !== '') {
            $pendingRentalsQuery->where(function ($query) use ($search): void {
                $query->where('desa', 'like', '%'.$search.'%')
                    ->orWhereHas('farmer', fn ($farmerQuery) => $farmerQuery->where('nama_lengkap', 'like', '%'.$search.'%'));
            });
        }

        $pendingRentals = $pendingRentalsQuery->limit(5)->get();
        $oldestPendingRental = (clone $pendingRentalsQuery)->reorder()->orderBy('tanggal_panen')->orderBy('id')->first();

        $seasonRentalCount = (int) (clone $seasonRentals)->count();
        $seasonPaidCount = (int) (clone $seasonRentals)->where('status_pembayaran', Rental::PAYMENT_PAID)->count();
        $paymentPercentage = $seasonRentalCount > 0
            ? (int) round(($seasonPaidCount / $seasonRentalCount) * 100)
            : 0;

        $paidSeasonRentals = (clone $seasonRentals)
            ->with('tariff')
            ->where('status_pembayaran', Rental::PAYMENT_PAID)
            ->get();

        $teamShares = [
            'supervisor' => (int) $paidSeasonRentals->sum(fn (Rental $rental): int => (int) ($rental->tariff?->bagian_pengawas ?? 0) * (int) $rental->jumlah_karung),
            'operator' => (int) $paidSeasonRentals->sum(fn (Rental $rental): int => (int) ($rental->tariff?->bagian_operator ?? 0) * (int) $rental->jumlah_karung),
            'helper' => (int) $paidSeasonRentals->sum(fn (Rental $rental): int => (int) ($rental->tariff?->bagian_pembantu ?? 0) * (int) $rental->jumlah_karung),
        ];

        $activities = ActivityLog::query()
            ->with('user')
            ->latest()
            ->limit(5)
            ->get();

        return view('supervisor.dashboard', [
            'seasonYear' => $seasonYear,
            'pendingCount' => $pendingCount,
            'pendingHarvestCount' => $pendingHarvestCount,
            'todayScheduled' => $todayScheduled,
            'unpaidAmount' => $unpaidAmount,
            'seasonPaidAmount' => $seasonPaidAmount,
            'seasonBags' => $seasonBags,
            'villageCash' => (int) $villageCash,
            'weeklyRows' => $weeklyRows,
            'upcomingHarvest' => $upcomingHarvest,
            'completeHarvest' => $completeHarvest,
            'pendingRentals' => $pendingRentals,
            'oldestPendingRental' => $oldestPendingRental,
            'paymentPercentage' => $paymentPercentage,
            'seasonPaidCount' => $seasonPaidCount,
            'seasonRentalCount' => $seasonRentalCount,
            'teamShares' => $teamShares,
            'search' => $search,
            'activities' => $activities,
        ]);
    }
}
