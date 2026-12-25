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
            'desa' => ['nullable', Rule::in(config('farmer.villages'))],
            'search' => ['nullable', 'string', 'max:100'],
        ]);
        $year = (int) ($filters['year'] ?? now()->year);
        $start = sprintf('%d-01-01', $year);
        $end = sprintf('%d-12-31', $year);
        $status = $filters['status'] ?? '';
        $desa = $filters['desa'] ?? '';
        $search = trim($filters['search'] ?? '');
        $numericSearch = preg_match('/^(?:SWH-)?0*(\d+)$/i', $search, $matches) === 1
            ? (int) $matches[1]
            : null;

        $statusCounts = Rental::query()
            ->whereBetween('tanggal_panen', [$start, $end])
            ->when($desa !== '', fn (Builder $query) => $query->where('desa', $desa))
            ->selectRaw('status_pembayaran, COUNT(*) AS payment_count')
            ->groupBy('status_pembayaran')
            ->pluck('payment_count', 'status_pembayaran')
            ->map(fn (string|int $count): int => (int) $count);

        $rentals = Rental::query()
            ->with(['farmer', 'supervisor', 'operator', 'helper', 'machine', 'paymentVerifier'])
            ->whereBetween('tanggal_panen', [$start, $end])
            ->when($status !== '', fn (Builder $query) => $query->where('status_pembayaran', $status))
            ->when($desa !== '', fn (Builder $query) => $query->where('desa', $desa))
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
            ->paginate(20)
            ->withQueryString();

        return view('admin.payments.index', [
            'rentals' => $rentals,
            'year' => $year,
            'yearOptions' => range(now()->year, 2000),
            'status' => $status,
            'statusCounts' => $statusCounts,
            'desa' => $desa,
            'villages' => config('farmer.villages'),
            'search' => $search,
        ]);
    }
}
