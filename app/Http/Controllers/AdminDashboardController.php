<?php

namespace App\Http\Controllers;

use App\Models\Machine;
use App\Models\Rental;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $admin = $request->user();

        abort_unless($admin instanceof User, 403);

        $currentYear = now()->year;
        $chart = collect(range($currentYear - 4, $currentYear))
            ->map(function (int $year): array {
                $start = sprintf('%d-01-01', $year);
                $end = sprintf('%d-12-31', $year);
                $rentals = Rental::query()
                    ->whereBetween('harvest_date', [$start, $end])
                    ->count();

                return [
                    'year' => $year,
                    'rental_count' => $rentals,
                ];
            });
        $maximumRentals = max(1, (int) $chart->max('rental_count'));

        $chart = $chart->map(fn (array $year): array => [
            ...$year,
            'bar_width' => round(($year['rental_count'] / $maximumRentals) * 100, 1),
        ]);

        return view('dashboard.admin', [
            'admin' => $admin,
            'metrics' => [
                'farmers' => User::query()->where('role', User::ROLE_FARMER)->count(),
                'staff' => User::query()->whereIn('role', [
                    User::ROLE_SUPERVISOR,
                    User::ROLE_OPERATOR,
                    User::ROLE_HELPER,
                ])->count(),
                'income' => Rental::query()
                    ->where('payment_status', Rental::PAYMENT_PAID)
                    ->sum('total_amount'),
                'machines' => Machine::query()->count(),
            ],
            'chart' => $chart,
        ]);
    }
}
