<?php

namespace App\Http\Controllers;

use App\Models\Machine;
use App\Models\Rental;
use App\Models\User;
use App\Models\VillageTariff;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminRentalController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'year' => ['nullable', 'integer', 'between:2000,2100'],
            'village' => ['nullable', Rule::in(config('farmer.villages'))],
            'status' => [
                'nullable',
                Rule::in([
                    Rental::PAYMENT_PAID,
                    Rental::PAYMENT_UNPAID,
                    Rental::PAYMENT_FAILED,
                    Rental::PAYMENT_EXPIRED,
                ]),
            ],
            'search' => ['nullable', 'string', 'max:100'],
        ]);
        $year = (int) ($filters['year'] ?? now()->year);
        $village = $filters['village'] ?? '';
        $status = $filters['status'] ?? '';
        $search = trim($filters['search'] ?? '');
        $numericSearch = preg_match('/^(?:SWH-)?0*(\d+)$/i', $search, $matches) === 1
            ? (int) $matches[1]
            : null;

        $query = Rental::query()
            ->whereBetween('harvest_date', [sprintf('%d-01-01', $year), sprintf('%d-12-31', $year)])
            ->when($village !== '', fn (Builder $query) => $query->where('village', $village))
            ->when($status !== '', fn (Builder $query) => $query->where('payment_status', $status))
            ->when($search !== '', function (Builder $query) use ($numericSearch, $search): void {
                $query->where(function (Builder $query) use ($numericSearch, $search): void {
                    $query->where('village', 'like', '%'.$search.'%')
                        ->orWhereHas('farmer', fn (Builder $farmerQuery) => $farmerQuery
                            ->where('nama_lengkap', 'like', '%'.$search.'%')
                            ->orWhere('desa', 'like', '%'.$search.'%'));

                    if ($numericSearch !== null) {
                        $query->orWhere('id', $numericSearch);
                    }
                });
            });

        $stats = (clone $query)
            ->selectRaw('payment_status, COUNT(*) AS cnt, COALESCE(SUM(total_amount), 0) AS total')
            ->groupBy('payment_status')
            ->get()
            ->keyBy('payment_status');

        $summary = (clone $query)
            ->selectRaw('COUNT(*) AS rental_count, COALESCE(SUM(bag_count), 0) AS total_bags, COALESCE(SUM(total_amount), 0) AS total_income')
            ->first();

        $rentals = $query
            ->with(['farmer', 'supervisor', 'operator', 'helper', 'machine', 'paymentVerifier'])
            ->latest('harvest_date')
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.rentals.index', [
            'rentals' => $rentals,
            'summary' => $summary,
            'stats' => $stats,
            'year' => $year,
            'yearOptions' => range(now()->year, 2000),
            'village' => $village,
            'status' => $status,
            'search' => $search,
            'villages' => config('farmer.villages'),
            'paymentStatuses' => [
                Rental::PAYMENT_PAID => 'Lunas',
                Rental::PAYMENT_UNPAID => 'Menunggu pembayaran',
                Rental::PAYMENT_FAILED => 'Gagal',
                Rental::PAYMENT_EXPIRED => 'Kedaluwarsa',
            ],
            'farmers' => User::query()->where('role', User::ROLE_FARMER)->where('is_active', true)->orderBy('nama_lengkap')->get(),
            'supervisors' => User::query()->where('role', User::ROLE_SUPERVISOR)->where('is_active', true)->orderBy('nama_lengkap')->get(),
            'operators' => User::query()->where('role', User::ROLE_OPERATOR)->where('is_active', true)->orderBy('nama_lengkap')->get(),
            'helpers' => User::query()->where('role', User::ROLE_HELPER)->where('is_active', true)->orderBy('nama_lengkap')->get(),
            'machines' => Machine::query()->where('status', Machine::STATUS_AVAILABLE)->orderBy('unit_code')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.rentals.create', [
            'farmers' => User::query()->where('role', User::ROLE_FARMER)->where('is_active', true)->orderBy('nama_lengkap')->get(),
            'supervisors' => User::query()->where('role', User::ROLE_SUPERVISOR)->where('is_active', true)->orderBy('nama_lengkap')->get(),
            'operators' => User::query()->where('role', User::ROLE_OPERATOR)->where('is_active', true)->orderBy('nama_lengkap')->get(),
            'helpers' => User::query()->where('role', User::ROLE_HELPER)->where('is_active', true)->orderBy('nama_lengkap')->get(),
            'machines' => Machine::query()->where('status', Machine::STATUS_AVAILABLE)->orderBy('unit_code')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'farmer_id' => ['required', Rule::exists('users', 'id')->where(fn (QueryBuilder $query) => $query->where('role', User::ROLE_FARMER)->where('is_active', true))],
            'supervisor_id' => ['required', Rule::exists('users', 'id')->where(fn (QueryBuilder $query) => $query->where('role', User::ROLE_SUPERVISOR)->where('is_active', true))],
            'operator_id' => ['required', Rule::exists('users', 'id')->where(fn (QueryBuilder $query) => $query->where('role', User::ROLE_OPERATOR)->where('is_active', true))],
            'helper_id' => ['required', Rule::exists('users', 'id')->where(fn (QueryBuilder $query) => $query->where('role', User::ROLE_HELPER)->where('is_active', true))],
            'machine_id' => ['required', Rule::exists('machines', 'id')->where(fn (QueryBuilder $query) => $query->where('status', Machine::STATUS_AVAILABLE))],
            'harvest_date' => ['required', 'date', 'before_or_equal:today'],
            'harvest_kg' => ['required', 'numeric', 'decimal:0,2', 'gt:0', 'max:1000000'],
            'bag_count' => ['required', 'integer', 'min:1', 'max:100000'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $farmer = User::query()->findOrFail($validated['farmer_id']);
        $creator = $request->user();

        abort_unless($creator instanceof User, 403);

        if (! $farmer->desa) {
            return back()->withInput()->withErrors([
                'farmer_id' => 'Akun petani belum memiliki data desa.',
            ]);
        }

        $tariff = VillageTariff::query()
            ->where('village', $farmer->desa)
            ->whereDate('effective_from', '<=', $validated['harvest_date'])
            ->orderByDesc('effective_from')
            ->first();

        if (! $tariff) {
            return back()->withInput()->withErrors([
                'harvest_date' => 'Belum ada tarif untuk desa petani pada tanggal panen tersebut.',
            ]);
        }

        Rental::query()->create([
            ...$validated,
            'village_tariff_id' => $tariff->id,
            'created_by' => $creator->id,
            'village' => $farmer->desa,
            'price_per_bag' => $tariff->price_per_bag,
            'total_amount' => $tariff->price_per_bag * $validated['bag_count'],
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);

        return redirect()->route('admin.rentals.index')->with('status', 'Data penyewaan berhasil dicatat dan menunggu verifikasi pembayaran pengawas.');
    }
}
