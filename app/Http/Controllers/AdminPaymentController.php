<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminPaymentController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'year' => ['nullable', 'integer', 'between:2000,'.now()->year],
            'status' => [
                'nullable',
                Rule::in([
                    Rental::PAYMENT_PAID,
                    Rental::PAYMENT_UNPAID,
                    Rental::PAYMENT_FAILED,
                    Rental::PAYMENT_EXPIRED,
                ]),
            ],
        ]);
        $year = (int) ($filters['year'] ?? now()->year);
        $start = sprintf('%d-01-01', $year);
        $end = sprintf('%d-12-31', $year);
        $status = $filters['status'] ?? '';

        $statusCounts = Rental::query()
            ->whereBetween('harvest_date', [$start, $end])
            ->selectRaw('payment_status, COUNT(*) AS payment_count')
            ->groupBy('payment_status')
            ->pluck('payment_count', 'payment_status')
            ->map(fn (string|int $count): int => (int) $count);

        $rentals = Rental::query()
            ->with('farmer')
            ->whereBetween('harvest_date', [$start, $end])
            ->when($status !== '', fn (Builder $query) => $query->where('payment_status', $status))
            ->latest('harvest_date')
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.payments.index', [
            'rentals' => $rentals,
            'year' => $year,
            'yearOptions' => range(now()->year, 2000),
            'status' => $status,
            'statusCounts' => $statusCounts,
        ]);
    }
}
