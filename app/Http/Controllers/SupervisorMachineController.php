<?php

namespace App\Http\Controllers;

use App\Models\Machine;
use App\Models\TutupHariKerja;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SupervisorMachineController extends Controller
{
    public function index(): View
    {
        $machines = Machine::query()
            ->orderBy('kode_unit')
            ->withSum('tutupHariKerja', 'total_biaya')
            ->withCount('tutupHariKerja')
            ->paginate(20);

        return view('supervisor.machines.index', [
            'machines' => $machines,
            'machineClosings' => TutupHariKerja::query()
                ->whereIn('alat_id', $machines->pluck('id'))
                ->latest('tanggal')
                ->latest('id')
                ->get()
                ->groupBy('alat_id'),
        ]);
    }

    public function updateStatus(Request $request, Machine $machine): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in([
                Machine::STATUS_AVAILABLE,
                Machine::STATUS_MAINTENANCE,
                Machine::STATUS_INACTIVE,
            ])],
        ]);

        $machine->update($validated);

        return back()->with('status', 'Status alat berhasil diperbarui.');
    }

    public function storeTutupHariKerja(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'alat_id' => ['required', 'integer', 'exists:alat_combine_harvester,id'],
            'tanggal' => [
                'required',
                'date',
                'before_or_equal:today',
                Rule::unique('tutup_hari_kerja', 'tanggal')
                    ->where(fn ($query) => $query->where('alat_id', $request->integer('alat_id'))),
            ],
            'liter_bbm' => ['required', 'numeric', 'decimal:0,2', 'gt:0', 'max:9999.99'],
            'harga_per_liter' => ['required', 'integer', 'min:1', 'max:1000000'],
            'lintang' => ['required', 'numeric', 'decimal:0,7', 'between:-90,90'],
            'bujur' => ['required', 'numeric', 'decimal:0,7', 'between:-180,180'],
            'jumlah_karung' => ['required', 'integer', 'min:0', 'max:1000000'],
        ], [
            'alat_id.required' => 'Alat wajib dipilih.',
            'alat_id.exists' => 'Alat yang dipilih tidak valid.',
            'tanggal.required' => 'Tanggal tutup hari kerja wajib diisi.',
            'tanggal.unique' => 'Tutup hari kerja untuk alat dan tanggal tersebut sudah tercatat.',
            'liter_bbm.required' => 'Liter BBM wajib diisi.',
            'liter_bbm.gt' => 'Liter BBM harus lebih dari 0.',
            'harga_per_liter.required' => 'Harga per liter wajib diisi.',
            'harga_per_liter.min' => 'Harga per liter minimal Rp1.',
            'lintang.required' => 'Lintang wajib diisi.',
            'lintang.numeric' => 'Lintang harus berupa angka.',
            'lintang.decimal' => 'Lintang maksimal 7 angka di belakang koma.',
            'lintang.between' => 'Lintang harus berada di antara -90 dan 90.',
            'bujur.required' => 'Bujur wajib diisi.',
            'bujur.numeric' => 'Bujur harus berupa angka.',
            'bujur.decimal' => 'Bujur maksimal 7 angka di belakang koma.',
            'bujur.between' => 'Bujur harus berada di antara -180 dan 180.',
            'jumlah_karung.required' => 'Jumlah karung wajib diisi.',
        ]);

        $user = $request->user();
        abort_unless($user instanceof User, 403);

        $totalBiaya = (int) round((float) $validated['liter_bbm'] * (int) $validated['harga_per_liter']);

        DB::transaction(function () use ($validated, $user, $totalBiaya): void {
            $machine = Machine::query()->whereKey($validated['alat_id'])->lockForUpdate()->firstOrFail();

            $closing = $machine->tutupHariKerja()->create([
                'tanggal' => $validated['tanggal'],
                'dicatat_oleh' => $user->id,
                'liter_bbm' => $validated['liter_bbm'],
                'harga_per_liter' => $validated['harga_per_liter'],
                'total_biaya' => $totalBiaya,
                'lintang' => $validated['lintang'],
                'bujur' => $validated['bujur'],
                'jumlah_karung' => $validated['jumlah_karung'],
            ]);

            $latest = $machine->tutupHariKerja()
                ->orderByDesc('tanggal')
                ->orderByDesc('id')
                ->first();

            if ($latest?->is($closing)) {
                $machine->update([
                    'lintang_pangkalan' => $closing->lintang,
                    'bujur_pangkalan' => $closing->bujur,
                ]);
            }
        });

        return back()->with('status', 'Tutup hari kerja berhasil dicatat.');
    }
}
