<?php

namespace Tests\Feature;

use App\Models\Machine;
use App\Models\Rental;
use App\Models\User;
use App\Models\VillageTariff;
use App\Services\HarvestCostService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class TariffSnapshotTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_transaksi_lama_tidak_terpengaruhi_tarif_baru(): void
    {
        $supervisor = User::factory()->create(['peran' => User::ROLE_SUPERVISOR, 'aktif' => true]);
        $farmer = User::factory()->create(['peran' => User::ROLE_FARMER, 'desa' => 'Panjaratan']);
        $operator = User::factory()->create(['peran' => User::ROLE_OPERATOR, 'aktif' => true]);
        $helper = User::factory()->create(['peran' => User::ROLE_HELPER, 'aktif' => true]);
        $machine = Machine::factory()->create(['status' => Machine::STATUS_AVAILABLE]);

        $lama = VillageTariff::query()->create([
            'desa' => 'Panjaratan',
            'harga_per_karung' => 35000,
            'bagian_pengawas' => 2000,
            'bagian_operator' => 5000,
            'bagian_pembantu' => 4000,
            'berlaku_mulai' => Carbon::parse('2026-01-01'),
            'dibuat_oleh' => $supervisor->id,
        ]);

        $rental = Rental::query()->create([
            'petani_id' => $farmer->id,
            'tarif_desa_id' => $lama->id,
            'pengawas_id' => $supervisor->id,
            'operator_id' => $operator->id,
            'pembantu_id' => $helper->id,
            'alat_id' => $machine->id,
            'desa' => 'Panjaratan',
            'tanggal_panen' => '2026-06-01',
            'jumlah_karung' => 10,
            'harga_per_karung' => 35000,
            'total_biaya' => 350000,
            'status_pembayaran' => Rental::PAYMENT_UNPAID,
            'status' => Rental::STATUS_ACTIVE,
            'bagian_pengawas' => 2000,
            'bagian_operator' => 5000,
            'bagian_pembantu' => 4000,
            'bagian_kas_desa' => 24000,
            'dibuat_oleh' => $supervisor->id,
        ]);

        VillageTariff::query()->create([
            'desa' => 'Panjaratan',
            'harga_per_karung' => 40000,
            'bagian_pengawas' => 2500,
            'bagian_operator' => 6000,
            'bagian_pembantu' => 4500,
            'berlaku_mulai' => Carbon::parse('2026-07-01'),
            'dibuat_oleh' => $supervisor->id,
        ]);

        $rental->refresh();

        $this->assertSame(35000, $rental->harga_per_karung);
        $this->assertSame(2000, $rental->bagian_pengawas);
        $this->assertSame(5000, $rental->bagian_operator);
        $this->assertSame(4000, $rental->bagian_pembantu);
        $this->assertSame(24000, $rental->bagian_kas_desa);
        $this->assertSame(350000, $rental->total_biaya);
    }

    public function test_tariff_for_mengambil_berlaku_mulai_terbaru_tidak_melebihi_tanggal_panen(): void
    {
        $desa = 'Tungkaran';
        VillageTariff::query()->create([
            'desa' => $desa,
            'harga_per_karung' => 30000,
            'bagian_pengawas' => 2000,
            'bagian_operator' => 5000,
            'bagian_pembantu' => 4000,
            'berlaku_mulai' => Carbon::parse('2026-01-01'),
        ]);
        $baru = VillageTariff::query()->create([
            'desa' => $desa,
            'harga_per_karung' => 40000,
            'bagian_pengawas' => 2500,
            'bagian_operator' => 6000,
            'bagian_pembantu' => 4500,
            'berlaku_mulai' => Carbon::parse('2026-06-01'),
        ]);

        $service = app(HarvestCostService::class);

        $this->assertSame($baru->id, $service->tariffFor($desa, '2026-07-01')->id);
        $this->assertSame($baru->id, $service->tariffFor($desa, '2026-06-01')->id);
        $this->assertNull($service->tariffFor($desa, '2025-12-31'));
    }
}
