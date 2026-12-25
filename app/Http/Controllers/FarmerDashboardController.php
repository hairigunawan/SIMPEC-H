<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreHarvestRequestRequest;
use App\Models\HarvestRequest;
use App\Models\Rental;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FarmerDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $farmer = $request->user();

        abort_unless($farmer instanceof User && $farmer->peran === 'petani' && $farmer->aktif, 403);

        $rentals = $farmer->farmerRentals()
            ->latest('tanggal_panen')
            ->latest('id')
            ->get();

        return view('dashboard.farmer', [
            'farmer' => $farmer,
            'rentals' => $rentals,
            'lahans' => $farmer->lahans()
                ->whereNull('diarsipkan_pada')
                ->orderBy('nama_lahan')
                ->get(),
            'harvestRequests' => HarvestRequest::query()
                ->with('lahan')
                ->where('petani_id', $farmer->id)
                ->latest('tanggal_diinginkan')
                ->latest('id')
                ->get(),
        ]);
    }

    public function storeHarvestRequest(StoreHarvestRequestRequest $request): RedirectResponse
    {
        $farmer = $request->user();
        abort_unless($farmer instanceof User && $farmer->peran === User::ROLE_FARMER && $farmer->aktif, 403);

        $validated = $request->validated();

        if (! $farmer->desa) {
            return back()->withErrors(['catatan' => 'Data desa akun petani belum lengkap.']);
        }

        try {
            HarvestRequest::query()->create([
                ...$validated,
                'petani_id' => $farmer->id,
                'desa' => $farmer->desa,
                'status' => HarvestRequest::STATUS_PENDING,
            ]);
        } catch (UniqueConstraintViolationException) {
            return back()->withInput()->withErrors([
                'lahan_id' => 'Lahan ini masih memiliki pengajuan aktif. Selesaikan atau tolak pengajuan tersebut sebelum mengajukan kembali.',
            ]);
        }

        return back()->with('status', 'Pengajuan panen berhasil dikirim.');
    }

    public function konfirmasiKarung(Request $request, Rental $rental): RedirectResponse
    {
        $farmer = $request->user();
        abort_unless($farmer instanceof User && $farmer->peran === User::ROLE_FARMER && $farmer->aktif, 403);
        abort_unless($rental->petani_id === $farmer->id, 403);
        abort_unless($rental->status_verifikasi === Rental::STATUS_VERIFIKASI_MENUNGGU, 409, 'Karung belum menunggu verifikasi petani.');

        $validated = $request->validate([
            'konfirmasi' => ['required', Rule::in(['sesuai', 'tidak_sesuai'])],
            'alasan' => ['nullable', 'string', 'max:2000'],
        ]);

        if ($validated['konfirmasi'] === 'sesuai') {
            $rental->update([
                'status_verifikasi' => Rental::STATUS_VERIFIKASI_KONFIRMASI_PETANI,
                'diverifikasi_pada' => now(),
                'diverifikasi_oleh' => $farmer->id,
                'catatan_sengketa' => null,
            ]);

            return back()->with('status', 'Karung panen telah Anda konfirmasi sebagai sesuai.');
        }

        abort_unless(filled($validated['alasan']), 422, 'Alasan wajib diisi apabila karung tidak sesuai.');

        $rental->update([
            'status_verifikasi' => Rental::STATUS_VERIFIKASI_DISENGKETAKAN,
            'catatan_sengketa' => $validated['alasan'],
        ]);

        return back()->with('status', 'Karung panen dicatat sebagai tidak sesuai dan mengajukan sengketa.');
    }
}
