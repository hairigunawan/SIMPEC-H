<?php

namespace Tests\Feature;

use App\Models\HarvestRequest;
use App\Models\Lahan;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class PengajuanLahanTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_petani_hanya_boleh_mengajukan_lahan_milik_sendiri_yang_belum_diarsipkan(): void
    {
        $farmer = User::factory()->create(['peran' => User::ROLE_FARMER, 'desa' => 'Tungkaran', 'aktif' => true]);
        $otherFarmer = User::factory()->create(['peran' => User::ROLE_FARMER, 'aktif' => true]);

        $ownLahan = Lahan::factory()->create([
            'petani_id' => $farmer->id,
            'desa' => 'Tungkaran',
            'diarsipkan_pada' => null,
        ]);
        $otherLahan = Lahan::factory()->create(['petani_id' => $otherFarmer->id]);
        $archivedLahan = Lahan::factory()->create([
            'petani_id' => $farmer->id,
            'diarsipkan_pada' => now(),
        ]);

        $this->actingAs($farmer)
            ->post(route('farmer.harvests.store'), [
                'lahan_id' => $ownLahan->id,
                'tanggal_diinginkan' => now()->addDays(3)->toDateString(),
                'perkiraan_jumlah_karung' => 10,
            ])
            ->assertSessionHas('status');

        $this->assertDatabaseHas('pengajuan_penyewaan', [
            'petani_id' => $farmer->id,
            'lahan_id' => $ownLahan->id,
            'status' => HarvestRequest::STATUS_PENDING,
        ]);

        $this->actingAs($farmer)
            ->post(route('farmer.harvests.store'), [
                'lahan_id' => $otherLahan->id,
                'tanggal_diinginkan' => now()->addDays(3)->toDateString(),
            ])
            ->assertSessionHasErrors('lahan_id');

        $this->actingAs($farmer)
            ->post(route('farmer.harvests.store'), [
                'lahan_id' => $archivedLahan->id,
                'tanggal_diinginkan' => now()->addDays(3)->toDateString(),
            ])
            ->assertSessionHasErrors('lahan_id');
    }

    public function test_satu_lahan_tidak_boleh_punya_dua_pengajuan_aktif(): void
    {
        $farmer = User::factory()->create(['peran' => User::ROLE_FARMER, 'desa' => 'Tungkaran', 'aktif' => true]);
        $lahan = Lahan::factory()->create(['petani_id' => $farmer->id, 'desa' => 'Tungkaran']);

        $this->actingAs($farmer)
            ->post(route('farmer.harvests.store'), [
                'lahan_id' => $lahan->id,
                'tanggal_diinginkan' => now()->addDays(3)->toDateString(),
                'perkiraan_jumlah_karung' => 10,
            ])
            ->assertSessionHas('status');

        $this->actingAs($farmer)
            ->post(route('farmer.harvests.store'), [
                'lahan_id' => $lahan->id,
                'tanggal_diinginkan' => now()->addDays(4)->toDateString(),
                'perkiraan_jumlah_karung' => 10,
            ])
            ->assertSessionHasErrors('lahan_id');

        $this->assertDatabaseCount('pengajuan_penyewaan', 1);
    }

    public function test_duplikat_pengajuan_aktif_ditangani_dengan_pesan_indonesia(): void
    {
        $farmer = User::factory()->create(['peran' => User::ROLE_FARMER, 'desa' => 'Tungkaran', 'aktif' => true]);
        $lahan = Lahan::factory()->create(['petani_id' => $farmer->id, 'desa' => 'Tungkaran']);

        HarvestRequest::query()->create([
            'petani_id' => $farmer->id,
            'lahan_id' => $lahan->id,
            'desa' => 'Tungkaran',
            'tanggal_diinginkan' => now()->addDays(3)->toDateString(),
            'status' => HarvestRequest::STATUS_SCHEDULED,
        ]);

        $response = $this->actingAs($farmer)
            ->post(route('farmer.harvests.store'), [
                'lahan_id' => $lahan->id,
                'tanggal_diinginkan' => now()->addDays(4)->toDateString(),
            ]);

        $response->assertSessionHasErrors('lahan_id');
        $this->assertStringContainsString('aktif', $response->getSession()->get('errors')->first('lahan_id'));

        $this->assertDatabaseCount('pengajuan_penyewaan', 1);
    }
}
