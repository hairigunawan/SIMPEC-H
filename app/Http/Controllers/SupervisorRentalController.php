<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Rental;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class SupervisorRentalController extends Controller
{
    public function complete(Request $request, Rental $rental): RedirectResponse
    {
        $supervisor = $request->user();
        abort_unless($supervisor instanceof User, 403);
        abort_unless($rental->pengawas_id === $supervisor->id, 403);

        $validated = $request->validate([
            'bukti_foto' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $proofPath = $request->hasFile('bukti_foto')
            ? $request->file('bukti_foto')->store('rental-proofs', 'local')
            : null;

        try {
            DB::transaction(function () use ($rental, $proofPath): void {
                $locked = Rental::query()->whereKey($rental->id)->lockForUpdate()->firstOrFail();

                abort_unless($locked->status === Rental::STATUS_ACTIVE, 409, 'Penyewaan sudah diselesaikan.');
                abort_unless($locked->status_pembayaran === Rental::PAYMENT_PAID, 409, 'Pembayaran penyewaan belum lunas.');

                $locked->update([
                    'status' => Rental::STATUS_COMPLETED,
                    'selesai_pada' => now(),
                    'bukti_foto' => $proofPath ?? $locked->bukti_foto,
                ]);
            });
        } catch (Throwable $exception) {
            if ($proofPath !== null) {
                Storage::disk('local')->delete($proofPath);
            }

            throw $exception;
        }

        return back()->with('status', 'Penyewaan berhasil diselesaikan.');
    }

    public function konfirmasiLangsung(Request $request, Rental $rental): RedirectResponse
    {
        $supervisor = $request->user();
        abort_unless($supervisor instanceof User, 403);
        abort_unless($rental->pengawas_id === $supervisor->id, 403);
        abort_unless($rental->status_verifikasi === Rental::STATUS_VERIFIKASI_MENUNGGU, 409, 'Karung belum menunggu verifikasi.');
        abort_unless($rental->status_pembayaran !== Rental::PAYMENT_PAID, 409, 'Karung tidak bisa diubah setelah pembayaran lunas.');

        $validated = $request->validate([
            'catatan' => ['required', 'string', 'max:2000'],
        ]);

        $rental->update([
            'status_verifikasi' => Rental::STATUS_VERIFIKASI_KONFIRMASI_LANGSUNG,
            'diverifikasi_pada' => now(),
            'diverifikasi_oleh' => $supervisor->id,
            'catatan_sengketa' => null,
        ]);

        return back()->with('status', 'Karung panen dikonfirmasi langsung di lokasi.');
    }

    public function sengketa(Request $request, Rental $rental): RedirectResponse
    {
        $supervisor = $request->user();
        abort_unless($supervisor instanceof User, 403);
        abort_unless($rental->pengawas_id === $supervisor->id, 403);
        abort_unless($rental->status_pembayaran !== Rental::PAYMENT_PAID, 409, 'Karung tidak bisa diubah setelah pembayaran lunas.');

        $validated = $request->validate([
            'jumlah_karung' => ['required', 'integer', 'min:1', 'max:100000'],
            'catatan' => ['nullable', 'string', 'max:5000'],
        ]);

        DB::transaction(function () use ($rental, $supervisor, $validated): void {
            $locked = Rental::query()->whereKey($rental->id)->lockForUpdate()->firstOrFail();
            abort_unless($locked->status_pembayaran !== Rental::PAYMENT_PAID, 409, 'Karung tidak bisa diubah setelah pembayaran lunas.');

            $jumlahLama = (int) $locked->jumlah_karung;
            $catatanLama = $locked->getOriginal('catatan_sengketa');

            Rental::query()->whereKey($locked->id)
                ->update([
                    'jumlah_karung' => $validated['jumlah_karung'],
                    'catatan_sengketa' => $validated['catatan'] ?? null,
                    'status_verifikasi' => Rental::STATUS_VERIFIKASI_MENUNGGU,
                    'diverifikasi_pada' => null,
                    'diverifikasi_oleh' => null,
                ]);

            ActivityLog::query()->create([
                'pengguna_id' => $supervisor->id,
                'aksi' => ActivityLog::ACTION_UPDATED,
                'tipe_subjek' => Rental::class,
                'id_subjek' => $locked->id,
                'label_subjek' => 'SWH-'.str_pad((string) $locked->getKey(), 5, '0', STR_PAD_LEFT),
                'deskripsi' => 'Sengketa verifikasi karung penyewaan',
                'perubahan' => [
                    'jumlah_karung' => ['old' => $jumlahLama, 'new' => (int) $validated['jumlah_karung']],
                    'catatan_sengketa' => ['old' => $locked->getOriginal('catatan_sengketa'), 'new' => $validated['catatan'] ?? null],
                ],
                'alamat_ip' => request()->ip(),
            ]);
        });

        return back()->with('status', 'Sengketa karung telah dicatat dan dikembalikan ke menunggu verifikasi.');
    }

    public function proof(Request $request, Rental $rental): StreamedResponse
    {
        $supervisor = $request->user();
        abort_unless($supervisor instanceof User, 403);
        abort_unless($rental->pengawas_id === $supervisor->id, 403);
        abort_unless(filled($rental->bukti_foto), 404);
        abort_unless(Storage::disk('local')->exists($rental->bukti_foto), 404);

        return Storage::disk('local')->response($rental->bukti_foto);
    }
}
