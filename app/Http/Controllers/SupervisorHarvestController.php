<?php

namespace App\Http\Controllers;

use App\Models\HarvestRequest;
use App\Models\Machine;
use App\Models\Rental;
use App\Models\User;
use App\Services\HarvestCostService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SupervisorHarvestController extends Controller
{
    public function __construct(private readonly HarvestCostService $costService) {}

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
            ->latest('tanggal_diinginkan')
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('supervisor.harvests.index', [
            'requests' => $requests,
            'status' => $status,
            'operators' => User::query()->where('peran', User::ROLE_OPERATOR)->where('aktif', true)->orderBy('nama_lengkap')->get(),
            'helpers' => User::query()->where('peran', User::ROLE_HELPER)->where('aktif', true)->orderBy('nama_lengkap')->get(),
            'machines' => Machine::query()->whereIn('status', [Machine::STATUS_AVAILABLE, Machine::STATUS_MAINTENANCE])->orderBy('kode_unit')->get(),
        ]);
    }

    public function approve(Request $request, HarvestRequest $harvestRequest): RedirectResponse
    {
        abort_unless($harvestRequest->status === HarvestRequest::STATUS_PENDING, 409);

        $validated = $request->validate([
            'operator_id' => ['required', Rule::exists('pengguna', 'id')->where(fn (QueryBuilder $query) => $query->where('peran', User::ROLE_OPERATOR)->where('aktif', true))],
            'pembantu_id' => ['required', Rule::exists('pengguna', 'id')->where(fn (QueryBuilder $query) => $query->where('peran', User::ROLE_HELPER)->where('aktif', true))],
            'alat_id' => ['required', Rule::exists('alat_combine_harvester', 'id')->where(fn (QueryBuilder $query) => $query->whereIn('status', [Machine::STATUS_AVAILABLE, Machine::STATUS_MAINTENANCE]))],
            'dijadwalkan_pada' => ['required', 'date', 'after_or_equal:today'],
            'catatan_keputusan' => ['nullable', 'string', 'max:2000'],
        ]);

        $user = $request->user();
        abort_unless($user instanceof User, 403);

        $harvestRequest->update([
            ...$validated,
            'status' => HarvestRequest::STATUS_SCHEDULED,
            'pengawas_id' => $user->id,
            'disepakati_pada' => now(),
        ]);

        return back()->with('status', 'Pengajuan disetujui dan jadwal panen dibuat.');
    }

    public function reject(Request $request, HarvestRequest $harvestRequest): RedirectResponse
    {
        abort_unless($harvestRequest->status === HarvestRequest::STATUS_PENDING, 409);

        $validated = $request->validate([
            'catatan_keputusan' => ['required', 'string', 'max:2000'],
        ]);

        $user = $request->user();
        abort_unless($user instanceof User, 403);

        $harvestRequest->update([
            ...$validated,
            'status' => HarvestRequest::STATUS_REJECTED,
            'pengawas_id' => $user->id,
            'disepakati_pada' => now(),
        ]);

        return back()->with('status', 'Pengajuan panen ditolak.');
    }

    public function complete(Request $request, HarvestRequest $harvestRequest): RedirectResponse
    {
        $supervisor = $request->user();
        abort_unless($supervisor instanceof User, 403);
        abort_unless($harvestRequest->pengawas_id === $supervisor->id, 403);
        abort_unless($harvestRequest->status === HarvestRequest::STATUS_SCHEDULED, 409);

        if (! $harvestRequest->operator_id || ! $harvestRequest->pembantu_id || ! $harvestRequest->alat_id) {
            return back()->withErrors(['tanggal_panen' => 'Data operator, pembantu, atau alat belum lengkap pada jadwal ini.']);
        }

        $validated = $request->validate([
            'tanggal_panen' => ['required', 'date', 'before_or_equal:today'],
            'jumlah_karung' => ['required', 'integer', 'min:1', 'max:100000'],
            'catatan' => ['nullable', 'string', 'max:5000'],
        ]);

        $tariff = $this->costService->tariffFor($harvestRequest->desa, $validated['tanggal_panen']);

        if (! $tariff) {
            return back()->withErrors(['tanggal_panen' => 'Belum ada tarif untuk desa ini pada tanggal panen tersebut.']);
        }

        DB::transaction(function () use ($harvestRequest, $supervisor, $validated, $tariff): void {
            $locked = HarvestRequest::query()->whereKey($harvestRequest->id)->lockForUpdate()->firstOrFail();

            abort_unless($locked->status === HarvestRequest::STATUS_SCHEDULED, 409);
            abort_if($locked->rental()->exists(), 409, 'Penyewaan untuk jadwal ini sudah tercatat.');

            Rental::query()->create([
                'pengajuan_penyewaan_id' => $locked->id,
                'petani_id' => $locked->petani_id,
                'tarif_desa_id' => $tariff->id,
                'pengawas_id' => $supervisor->id,
                'operator_id' => $locked->operator_id,
                'pembantu_id' => $locked->pembantu_id,
                'alat_id' => $locked->alat_id,
                'dibuat_oleh' => $supervisor->id,
                'desa' => $locked->desa,
                'tanggal_panen' => $validated['tanggal_panen'],
                'jumlah_karung' => $validated['jumlah_karung'],
                'harga_per_karung' => (int) $tariff->harga_per_karung,
                'total_biaya' => $this->costService->total($tariff, (int) $validated['jumlah_karung']),
                'bagian_pengawas' => (int) $tariff->bagian_pengawas,
                'bagian_operator' => (int) $tariff->bagian_operator,
                'bagian_pembantu' => (int) $tariff->bagian_pembantu,
                'bagian_kas_desa' => (int) $tariff->bagian_kas_desa,
                'status_pembayaran' => Rental::PAYMENT_UNPAID,
                'status' => Rental::STATUS_ACTIVE,
                'catatan' => $validated['catatan'] ?? null,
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
                ->where('pengawas_id', $supervisor->id)
                ->whereIn('status', [HarvestRequest::STATUS_SCHEDULED, HarvestRequest::STATUS_COMPLETED])
                ->orderBy('dijadwalkan_pada')
                ->paginate(20),
            'calendarRequests' => HarvestRequest::query()
                ->with(['farmer', 'operator', 'helper', 'machine'])
                ->where('pengawas_id', $supervisor->id)
                ->whereIn('status', [HarvestRequest::STATUS_SCHEDULED, HarvestRequest::STATUS_COMPLETED])
                ->whereNotNull('dijadwalkan_pada')
                ->orderBy('dijadwalkan_pada')
                ->get(),
            'farmers' => User::query()->where('peran', User::ROLE_FARMER)->where('aktif', true)->orderBy('nama_lengkap')->get(),
            'operators' => User::query()->where('peran', User::ROLE_OPERATOR)->where('aktif', true)->orderBy('nama_lengkap')->get(),
            'helpers' => User::query()->where('peran', User::ROLE_HELPER)->where('aktif', true)->orderBy('nama_lengkap')->get(),
            'machines' => Machine::query()->whereIn('status', [Machine::STATUS_AVAILABLE, Machine::STATUS_MAINTENANCE])->orderBy('kode_unit')->get(),
        ]);
    }

    public function storeSchedule(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'petani_id' => ['required', Rule::exists('pengguna', 'id')->where(fn (QueryBuilder $query) => $query->where('peran', User::ROLE_FARMER)->where('aktif', true))],
            'operator_id' => ['required', Rule::exists('pengguna', 'id')->where(fn (QueryBuilder $query) => $query->where('peran', User::ROLE_OPERATOR)->where('aktif', true))],
            'pembantu_id' => ['required', Rule::exists('pengguna', 'id')->where(fn (QueryBuilder $query) => $query->where('peran', User::ROLE_HELPER)->where('aktif', true))],
            'alat_id' => ['required', Rule::exists('alat_combine_harvester', 'id')->where(fn (QueryBuilder $query) => $query->whereIn('status', [Machine::STATUS_AVAILABLE, Machine::STATUS_MAINTENANCE]))],
            'dijadwalkan_pada' => ['required', 'date', 'after_or_equal:today'],
            'catatan_keputusan' => ['nullable', 'string', 'max:2000'],
        ]);

        $supervisor = $request->user();
        abort_unless($supervisor instanceof User, 403);
        $farmer = User::query()->findOrFail($validated['petani_id']);

        abort_unless(filled($farmer->desa), 422, 'Data desa petani belum lengkap.');

        HarvestRequest::query()->create([
            'petani_id' => $farmer->id,
            'desa' => $farmer->desa,
            'tanggal_diinginkan' => substr((string) $validated['dijadwalkan_pada'], 0, 10),
            'status' => HarvestRequest::STATUS_SCHEDULED,
            'pengawas_id' => $supervisor->id,
            'operator_id' => $validated['operator_id'],
            'pembantu_id' => $validated['pembantu_id'],
            'alat_id' => $validated['alat_id'],
            'dijadwalkan_pada' => $validated['dijadwalkan_pada'],
            'disepakati_pada' => now(),
            'catatan_keputusan' => $validated['catatan_keputusan'] ?? null,
        ]);

        return redirect()->route('supervisor.harvests.schedule')->with('status', 'Jadwal pemanenan berhasil ditambahkan.');
    }

    public function updateSchedule(Request $request, HarvestRequest $harvestRequest): RedirectResponse
    {
        $supervisor = $request->user();
        abort_unless($supervisor instanceof User, 403);
        abort_unless($harvestRequest->pengawas_id === $supervisor->id, 403);
        abort_unless($harvestRequest->status === HarvestRequest::STATUS_SCHEDULED, 409);

        $validated = $request->validate([
            'operator_id' => ['required', Rule::exists('pengguna', 'id')->where(fn (QueryBuilder $query) => $query->where('peran', User::ROLE_OPERATOR)->where('aktif', true))],
            'pembantu_id' => ['required', Rule::exists('pengguna', 'id')->where(fn (QueryBuilder $query) => $query->where('peran', User::ROLE_HELPER)->where('aktif', true))],
            'alat_id' => ['required', Rule::exists('alat_combine_harvester', 'id')->where(fn (QueryBuilder $query) => $query->whereIn('status', [Machine::STATUS_AVAILABLE, Machine::STATUS_MAINTENANCE]))],
            'dijadwalkan_pada' => ['required', 'date', 'after_or_equal:today'],
        ]);

        $harvestRequest->update([
            ...$validated,
            'tanggal_diinginkan' => substr((string) $validated['dijadwalkan_pada'], 0, 10),
        ]);

        return back()->with('status', 'Jadwal dan penugasan petugas berhasil diperbarui.');
    }
}
