<?php

namespace App\Http\Controllers;

use App\Models\HarvestRequest;
use App\Models\Machine;
use App\Models\Rental;
use App\Models\User;
use App\Models\VillageTariff;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SupervisorHarvestController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->validate([
            'status' => ['nullable', Rule::in([
                HarvestRequest::STATUS_PENDING,
                HarvestRequest::STATUS_APPROVED,
                HarvestRequest::STATUS_REJECTED,
                HarvestRequest::STATUS_SCHEDULED,
                HarvestRequest::STATUS_COMPLETED,
            ])],
        ])['status'] ?? '';

        $requests = HarvestRequest::query()
            ->with(['farmer', 'supervisor', 'operator', 'helper', 'machine'])
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->latest('preferred_date')
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('supervisor.harvests.index', [
            'requests' => $requests,
            'status' => $status,
            'operators' => User::query()->where('role', User::ROLE_OPERATOR)->where('is_active', true)->orderBy('nama_lengkap')->get(),
            'helpers' => User::query()->where('role', User::ROLE_HELPER)->where('is_active', true)->orderBy('nama_lengkap')->get(),
            'machines' => Machine::query()->whereIn('status', [Machine::STATUS_AVAILABLE, Machine::STATUS_MAINTENANCE])->orderBy('unit_code')->get(),
        ]);
    }

    public function approve(Request $request, HarvestRequest $harvestRequest): RedirectResponse
    {
        abort_unless($harvestRequest->status === HarvestRequest::STATUS_PENDING, 409);

        $validated = $request->validate([
            'operator_id' => ['required', Rule::exists('users', 'id')->where(fn (QueryBuilder $query) => $query->where('role', User::ROLE_OPERATOR)->where('is_active', true))],
            'helper_id' => ['required', Rule::exists('users', 'id')->where(fn (QueryBuilder $query) => $query->where('role', User::ROLE_HELPER)->where('is_active', true))],
            'machine_id' => ['required', Rule::exists('machines', 'id')->where(fn (QueryBuilder $query) => $query->whereIn('status', [Machine::STATUS_AVAILABLE, Machine::STATUS_MAINTENANCE]))],
            'scheduled_at' => ['required', 'date', 'after_or_equal:today'],
            'decision_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $user = $request->user();
        abort_unless($user instanceof User, 403);

        $harvestRequest->update([
            ...$validated,
            'status' => HarvestRequest::STATUS_SCHEDULED,
            'supervisor_id' => $user->id,
            'agreed_at' => now(),
        ]);

        return back()->with('status', 'Pengajuan disetujui dan jadwal panen dibuat.');
    }

    public function reject(Request $request, HarvestRequest $harvestRequest): RedirectResponse
    {
        abort_unless($harvestRequest->status === HarvestRequest::STATUS_PENDING, 409);

        $validated = $request->validate([
            'decision_notes' => ['required', 'string', 'max:2000'],
        ]);

        $user = $request->user();
        abort_unless($user instanceof User, 403);

        $harvestRequest->update([
            ...$validated,
            'status' => HarvestRequest::STATUS_REJECTED,
            'supervisor_id' => $user->id,
            'agreed_at' => now(),
        ]);

        return back()->with('status', 'Pengajuan panen ditolak.');
    }

    public function complete(Request $request, HarvestRequest $harvestRequest): RedirectResponse
    {
        $supervisor = $request->user();
        abort_unless($supervisor instanceof User, 403);
        abort_unless($harvestRequest->supervisor_id === $supervisor->id, 403);
        abort_unless($harvestRequest->status === HarvestRequest::STATUS_SCHEDULED, 409);

        if (! $harvestRequest->operator_id || ! $harvestRequest->helper_id || ! $harvestRequest->machine_id) {
            return back()->withErrors(['harvest_date' => 'Data operator, pembantu, atau alat belum lengkap pada jadwal ini.']);
        }

        $validated = $request->validate([
            'harvest_date' => ['required', 'date', 'before_or_equal:today'],
            'harvest_kg' => ['required', 'numeric', 'decimal:0,2', 'gt:0', 'max:1000000'],
            'bag_count' => ['required', 'integer', 'min:1', 'max:100000'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $tariff = VillageTariff::query()
            ->where('village', $harvestRequest->village)
            ->whereDate('effective_from', '<=', $validated['harvest_date'])
            ->orderByDesc('effective_from')
            ->first();

        if (! $tariff) {
            return back()->withErrors(['harvest_date' => 'Belum ada tarif untuk desa ini pada tanggal panen tersebut.']);
        }

        DB::transaction(function () use ($harvestRequest, $supervisor, $validated, $tariff): void {
            $locked = HarvestRequest::query()->whereKey($harvestRequest->id)->lockForUpdate()->firstOrFail();

            abort_unless($locked->status === HarvestRequest::STATUS_SCHEDULED, 409);
            abort_if($locked->rental()->exists(), 409, 'Penyewaan untuk jadwal ini sudah tercatat.');

            Rental::query()->create([
                'harvest_request_id' => $locked->id,
                'farmer_id' => $locked->farmer_id,
                'village_tariff_id' => $tariff->id,
                'supervisor_id' => $supervisor->id,
                'operator_id' => $locked->operator_id,
                'helper_id' => $locked->helper_id,
                'machine_id' => $locked->machine_id,
                'created_by' => $supervisor->id,
                'village' => $locked->village,
                'harvest_date' => $validated['harvest_date'],
                'harvest_kg' => $validated['harvest_kg'],
                'bag_count' => $validated['bag_count'],
                'price_per_bag' => $tariff->price_per_bag,
                'total_amount' => $tariff->price_per_bag * $validated['bag_count'],
                'payment_status' => Rental::PAYMENT_UNPAID,
                'notes' => $validated['notes'] ?? null,
            ]);

            $locked->update(['status' => HarvestRequest::STATUS_COMPLETED]);
        });

        return back()->with('status', 'Panen diselesaikan dan data penyewaan berhasil dibuat.');
    }

    public function schedule(Request $request): View
    {
        $supervisor = $request->user();
        abort_unless($supervisor instanceof User, 403);

        return view('supervisor.harvests.schedule', [
            'requests' => HarvestRequest::query()
                ->with(['farmer', 'operator', 'helper', 'machine', 'rental'])
                ->where('supervisor_id', $supervisor->id)
                ->whereIn('status', [HarvestRequest::STATUS_SCHEDULED, HarvestRequest::STATUS_COMPLETED])
                ->orderBy('scheduled_at')
                ->paginate(20),
            'calendarRequests' => HarvestRequest::query()
                ->with(['farmer', 'operator', 'helper', 'machine'])
                ->where('supervisor_id', $supervisor->id)
                ->whereIn('status', [HarvestRequest::STATUS_SCHEDULED, HarvestRequest::STATUS_COMPLETED])
                ->whereNotNull('scheduled_at')
                ->orderBy('scheduled_at')
                ->get(),
            'farmers' => User::query()->where('role', User::ROLE_FARMER)->where('is_active', true)->orderBy('nama_lengkap')->get(),
            'operators' => User::query()->where('role', User::ROLE_OPERATOR)->where('is_active', true)->orderBy('nama_lengkap')->get(),
            'helpers' => User::query()->where('role', User::ROLE_HELPER)->where('is_active', true)->orderBy('nama_lengkap')->get(),
            'machines' => Machine::query()->whereIn('status', [Machine::STATUS_AVAILABLE, Machine::STATUS_MAINTENANCE])->orderBy('unit_code')->get(),
        ]);
    }

    public function storeSchedule(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'farmer_id' => ['required', Rule::exists('users', 'id')->where(fn (QueryBuilder $query) => $query->where('role', User::ROLE_FARMER)->where('is_active', true))],
            'operator_id' => ['required', Rule::exists('users', 'id')->where(fn (QueryBuilder $query) => $query->where('role', User::ROLE_OPERATOR)->where('is_active', true))],
            'helper_id' => ['required', Rule::exists('users', 'id')->where(fn (QueryBuilder $query) => $query->where('role', User::ROLE_HELPER)->where('is_active', true))],
            'machine_id' => ['required', Rule::exists('machines', 'id')->where(fn (QueryBuilder $query) => $query->whereIn('status', [Machine::STATUS_AVAILABLE, Machine::STATUS_MAINTENANCE]))],
            'scheduled_at' => ['required', 'date', 'after_or_equal:today'],
            'decision_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $supervisor = $request->user();
        abort_unless($supervisor instanceof User, 403);
        $farmer = User::query()->findOrFail($validated['farmer_id']);

        abort_unless(filled($farmer->desa), 422, 'Data desa petani belum lengkap.');

        HarvestRequest::query()->create([
            'farmer_id' => $farmer->id,
            'village' => $farmer->desa,
            'preferred_date' => substr((string) $validated['scheduled_at'], 0, 10),
            'status' => HarvestRequest::STATUS_SCHEDULED,
            'supervisor_id' => $supervisor->id,
            'operator_id' => $validated['operator_id'],
            'helper_id' => $validated['helper_id'],
            'machine_id' => $validated['machine_id'],
            'scheduled_at' => $validated['scheduled_at'],
            'agreed_at' => now(),
            'decision_notes' => $validated['decision_notes'] ?? null,
        ]);

        return redirect()->route('supervisor.harvests.schedule')->with('status', 'Jadwal pemanenan berhasil ditambahkan.');
    }

    public function updateSchedule(Request $request, HarvestRequest $harvestRequest): RedirectResponse
    {
        $supervisor = $request->user();
        abort_unless($supervisor instanceof User, 403);
        abort_unless($harvestRequest->supervisor_id === $supervisor->id, 403);
        abort_unless($harvestRequest->status === HarvestRequest::STATUS_SCHEDULED, 409);

        $validated = $request->validate([
            'operator_id' => ['required', Rule::exists('users', 'id')->where(fn (QueryBuilder $query) => $query->where('role', User::ROLE_OPERATOR)->where('is_active', true))],
            'helper_id' => ['required', Rule::exists('users', 'id')->where(fn (QueryBuilder $query) => $query->where('role', User::ROLE_HELPER)->where('is_active', true))],
            'machine_id' => ['required', Rule::exists('machines', 'id')->where(fn (QueryBuilder $query) => $query->whereIn('status', [Machine::STATUS_AVAILABLE, Machine::STATUS_MAINTENANCE]))],
            'scheduled_at' => ['required', 'date', 'after_or_equal:today'],
        ]);

        $harvestRequest->update([
            ...$validated,
            'preferred_date' => substr((string) $validated['scheduled_at'], 0, 10),
        ]);

        return back()->with('status', 'Jadwal dan penugasan petugas berhasil diperbarui.');
    }
}
