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
            ->where('supervisor_id', $supervisor->id)
            ->whereYear('harvest_date', $seasonYear);

        $pendingCount = (int) Rental::query()
            ->where('supervisor_id', $supervisor->id)
            ->where('payment_status', Rental::PAYMENT_UNPAID)
            ->count();

        $pendingHarvestCount = (int) HarvestRequest::query()
            ->where('status', HarvestRequest::STATUS_PENDING)
            ->count();

        $todayScheduled = HarvestRequest::query()
            ->where('supervisor_id', $supervisor->id)
            ->where('status', HarvestRequest::STATUS_SCHEDULED)
            ->whereDate('scheduled_at', today())
            ->exists();

        $unpaidAmount = (int) Rental::query()
            ->where('supervisor_id', $supervisor->id)
            ->where('payment_status', Rental::PAYMENT_UNPAID)
            ->sum('total_amount');

        $seasonPaidAmount = (int) (clone $seasonRentals)
            ->where('payment_status', Rental::PAYMENT_PAID)
            ->sum('total_amount');

        $seasonBags = (int) (clone $seasonRentals)->sum('bag_count');

        $villageCash = (clone $seasonRentals)
            ->where('payment_status', Rental::PAYMENT_PAID)
            ->with('tariff')
            ->get()
            ->sum(function (Rental $rental): int {
                $tariff = $rental->tariff;

                if ($tariff === null) {
                    return 0;
                }

                $villageSharePerBag = (int) $rental->price_per_bag
                    - (int) $tariff->supervisor_share
                    - (int) $tariff->operator_share
                    - (int) $tariff->helper_share;

                return max(0, $villageSharePerBag) * (int) $rental->bag_count;
            });

        $weeklyRows = (clone $seasonRentals)
            ->get(['harvest_date', 'bag_count'])
            ->groupBy(fn (Rental $rental): string => $rental->harvest_date->copy()->startOfWeek()->toDateString())
            ->map(function ($group, string $weekStart): array {
                $start = Carbon::parse($weekStart);

                return [
                    'label' => $start->locale('id')->translatedFormat('j M'),
                    'bags' => (int) $group->sum('bag_count'),
                    'current' => $start->isSameWeek(now()),
                ];
            })
            ->sortKeys()
            ->values()
            ->all();

        $upcomingHarvest = HarvestRequest::query()
            ->with('farmer')
            ->where('supervisor_id', $supervisor->id)
            ->where('status', HarvestRequest::STATUS_SCHEDULED)
            ->where('scheduled_at', '>=', now())
            ->orderBy('scheduled_at')
            ->first();

        $pendingRentalsQuery = Rental::query()
            ->with('farmer')
            ->where('supervisor_id', $supervisor->id)
            ->where('payment_status', Rental::PAYMENT_UNPAID)
            ->orderBy('harvest_date')
            ->orderBy('id');

        if ($search !== '') {
            $pendingRentalsQuery->whereHas('farmer', fn ($query) => $query->where('nama_lengkap', 'like', '%'.$search.'%'));
        }

        $pendingRentals = $pendingRentalsQuery->limit(5)->get();
        $oldestPendingRental = (clone $pendingRentalsQuery)->reorder()->orderBy('harvest_date')->orderBy('id')->first();

        $seasonRentalCount = (int) (clone $seasonRentals)->count();
        $seasonPaidCount = (int) (clone $seasonRentals)->where('payment_status', Rental::PAYMENT_PAID)->count();
        $paymentPercentage = $seasonRentalCount > 0
            ? (int) round(($seasonPaidCount / $seasonRentalCount) * 100)
            : 0;

        $paidSeasonRentals = (clone $seasonRentals)
            ->with('tariff')
            ->where('payment_status', Rental::PAYMENT_PAID)
            ->get();

        $teamShares = [
            'supervisor' => (int) $paidSeasonRentals->sum(fn (Rental $rental): int => (int) ($rental->tariff?->supervisor_share ?? 0) * (int) $rental->bag_count),
            'operator' => (int) $paidSeasonRentals->sum(fn (Rental $rental): int => (int) ($rental->tariff?->operator_share ?? 0) * (int) $rental->bag_count),
            'helper' => (int) $paidSeasonRentals->sum(fn (Rental $rental): int => (int) ($rental->tariff?->helper_share ?? 0) * (int) $rental->bag_count),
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
