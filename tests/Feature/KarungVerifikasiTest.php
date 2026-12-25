<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Rental;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class KarungVerifikasiTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_sengketa_mencatat_nilai_lama_dan_baru_ke_log_aktivitas_dan_kembalikan_ke_menunggu(): void
    {
        $supervisor = User::factory()->create(['peran' => User::ROLE_SUPERVISOR, 'aktif' => true]);
        $farmer = User::factory()->create(['peran' => User::ROLE_FARMER, 'desa' => 'Tungkaran']);

        $rental = Rental::factory()->create([
            'pengawas_id' => $supervisor->id,
            'petani_id' => $farmer->id,
            'status_verifikasi' => Rental::STATUS_VERIFIKASI_MENUNGGU,
            'status_pembayaran' => Rental::PAYMENT_UNPAID,
            'jumlah_karung' => 10,
        ]);

        $this->actingAs($supervisor)
            ->patch(route('supervisor.rentals.sengketa', $rental), [
                'jumlah_karung' => 15,
                'catatan' => 'Karung kurang sesuai di lokasi.',
            ])
            ->assertRedirect();

        $rental->refresh();
        $this->assertSame(15, $rental->jumlah_karung);
        $this->assertSame(Rental::STATUS_VERIFIKASI_MENUNGGU, $rental->status_verifikasi);
        $this->assertSame('Karung kurang sesuai di lokasi.', $rental->catatan_sengketa);

        $this->assertDatabaseHas('log_aktivitas', [
            'pengguna_id' => $supervisor->id,
            'tipe_subjek' => Rental::class,
            'id_subjek' => $rental->id,
            'deskripsi' => 'Sengketa verifikasi karung penyewaan',
        ]);

        $log = ActivityLog::query()
            ->where('tipe_subjek', Rental::class)
            ->where('id_subjek', $rental->id)
            ->where('deskripsi', 'Sengketa verifikasi karung penyewaan')
            ->latest()
            ->first();

        $this->assertNotNull($log);
        $this->assertSame(['old' => 10, 'new' => 15], $log->perubahan['jumlah_karung'] ?? null);
    }

    public function test_sengketa_dihibatkan_setelah_pembayaran_lunas(): void
    {
        $supervisor = User::factory()->create(['peran' => User::ROLE_SUPERVISOR, 'aktif' => true]);

        $rental = Rental::factory()->create([
            'pengawas_id' => $supervisor->id,
            'status_verifikasi' => Rental::STATUS_VERIFIKASI_KONFIRMASI_LANGSUNG,
            'status_pembayaran' => Rental::PAYMENT_PAID,
            'jumlah_karung' => 10,
        ]);

        $this->actingAs($supervisor)
            ->patch(route('supervisor.rentals.sengketa', $rental), ['jumlah_karung' => 15])
            ->assertStatus(409);

        $this->assertSame(10, $rental->refresh()->jumlah_karung);
        $this->assertSame(Rental::STATUS_VERIFIKASI_KONFIRMASI_LANGSUNG, $rental->status_verifikasi);
    }

    public function test_pembayaran_tunai_diblokir_sebelum_karung_diverifikasi(): void
    {
        $supervisor = User::factory()->create(['peran' => User::ROLE_SUPERVISOR, 'aktif' => true]);
        $rental = Rental::factory()->create([
            'pengawas_id' => $supervisor->id,
            'status_verifikasi' => Rental::STATUS_VERIFIKASI_MENUNGGU,
            'status_pembayaran' => Rental::PAYMENT_UNPAID,
        ]);

        $this->actingAs($supervisor)
            ->patch(route('supervisor.payments.paid', $rental))
            ->assertStatus(409);

        $this->assertDatabaseCount('pembayaran', 0);
        $this->assertSame(Rental::PAYMENT_UNPAID, $rental->refresh()->status_pembayaran);
    }
}
