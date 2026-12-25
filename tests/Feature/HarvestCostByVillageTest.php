<?php

namespace Tests\Feature;

use App\Models\HarvestRequest;
use App\Models\Lahan;
use App\Models\Machine;
use App\Models\Rental;
use App\Models\User;
use App\Models\VillageTariff;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class HarvestCostByVillageTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_manual_rental_uses_effective_tariff_for_farmer_village(): void
    {
        $this->travelTo('2026-03-15 09:00:00');
        $admin = User::factory()->create(['peran' => User::ROLE_ADMIN]);
        $farmer = User::factory()->create(['peran' => User::ROLE_FARMER, 'desa' => 'Panjaratan']);
        $supervisor = User::factory()->create(['peran' => User::ROLE_SUPERVISOR]);
        $operator = User::factory()->create(['peran' => User::ROLE_OPERATOR]);
        $helper = User::factory()->create(['peran' => User::ROLE_HELPER]);
        $machine = Machine::factory()->create();

        VillageTariff::factory()->create([
            'desa' => 'Panjaratan',
            'harga_per_karung' => 20000,
            'berlaku_mulai' => '2025-01-01',
        ]);
        $effectiveTariff = VillageTariff::factory()->create([
            'desa' => 'Panjaratan',
            'harga_per_karung' => 25000,
            'berlaku_mulai' => '2026-01-01',
        ]);
        VillageTariff::factory()->create([
            'desa' => 'Panjaratan',
            'harga_per_karung' => 35000,
            'berlaku_mulai' => '2026-04-01',
        ]);
        VillageTariff::factory()->create([
            'desa' => 'Kramat',
            'harga_per_karung' => 40000,
            'berlaku_mulai' => '2026-01-01',
        ]);

        $lahan = Lahan::query()->create([
            'petani_id' => $farmer->id,
            'nama_lahan' => 'Sawah ujung desa',
            'alamat_patokan' => 'RT 01',
            'desa' => 'Panjaratan',
            'lintang' => -3.7659500,
            'bujur' => 114.6955115,
            'luas_hektar' => 1.00,
            'diarsipkan_pada' => null,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.rentals.store'), [
                'petani_id' => $farmer->id,
                'lahan_id' => $lahan->id,
                'pengawas_id' => $supervisor->id,
                'operator_id' => $operator->id,
                'pembantu_id' => $helper->id,
                'alat_id' => $machine->id,
                'tanggal_panen' => '2026-03-10',
                'jumlah_karung' => 12,
            ])
            ->assertRedirect(route('admin.rentals.index'));

        $rental = Rental::query()->firstOrFail();

        $this->assertSame($effectiveTariff->id, $rental->tarif_desa_id);
        $this->assertSame('Panjaratan', $rental->desa);
        $this->assertSame(25000, $rental->harga_per_karung);
        $this->assertSame(300000, $rental->total_biaya);
    }

    public function test_admin_manual_rental_rejects_farmer_village_without_tariff_even_when_another_village_has_one(): void
    {
        $admin = User::factory()->create(['peran' => User::ROLE_ADMIN]);
        $farmer = User::factory()->create(['peran' => User::ROLE_FARMER, 'desa' => 'Kramat']);
        $supervisor = User::factory()->create(['peran' => User::ROLE_SUPERVISOR]);
        $operator = User::factory()->create(['peran' => User::ROLE_OPERATOR]);
        $helper = User::factory()->create(['peran' => User::ROLE_HELPER]);
        $machine = Machine::factory()->create();

        VillageTariff::factory()->create([
            'desa' => 'Panjaratan',
            'harga_per_karung' => 25000,
            'berlaku_mulai' => '2026-01-01',
        ]);

        $lahan = Lahan::query()->create([
            'petani_id' => $farmer->id,
            'nama_lahan' => 'Sawah ujung desa',
            'alamat_patokan' => 'RT 01',
            'desa' => 'Panjaratan',
            'lintang' => -3.7659500,
            'bujur' => 114.6955115,
            'luas_hektar' => 1.00,
            'diarsipkan_pada' => null,
        ]);

        $this->actingAs($admin)
            ->from(route('admin.rentals.create'))
            ->post(route('admin.rentals.store'), [
                'petani_id' => $farmer->id,
                'lahan_id' => $lahan->id,
                'pengawas_id' => $supervisor->id,
                'operator_id' => $operator->id,
                'pembantu_id' => $helper->id,
                'alat_id' => $machine->id,
                'tanggal_panen' => '2026-03-10',
                'jumlah_karung' => 12,
            ])
            ->assertRedirect(route('admin.rentals.create'))
            ->assertSessionHasErrors('tanggal_panen');

        $this->assertDatabaseCount('transaksi_penyewaan', 0);
    }

    public function test_supervisor_harvest_completion_uses_effective_tariff_for_request_village(): void
    {
        $this->travelTo('2026-03-15 09:00:00');
        [$supervisor, $harvestRequest] = $this->scheduledHarvest('Kramat');

        VillageTariff::factory()->create([
            'desa' => 'Kramat',
            'harga_per_karung' => 28000,
            'berlaku_mulai' => '2026-01-01',
        ]);
        $effectiveTariff = VillageTariff::factory()->create([
            'desa' => 'Kramat',
            'harga_per_karung' => 33000,
            'berlaku_mulai' => '2026-03-01',
        ]);
        VillageTariff::factory()->create([
            'desa' => 'Kramat',
            'harga_per_karung' => 40000,
            'berlaku_mulai' => '2026-04-01',
        ]);
        VillageTariff::factory()->create([
            'desa' => 'Panjaratan',
            'harga_per_karung' => 25000,
            'berlaku_mulai' => '2026-01-01',
        ]);

        $this->actingAs($supervisor)
            ->patch(route('supervisor.harvests.complete', $harvestRequest), [
                'tanggal_panen' => '2026-03-15',
                'jumlah_karung' => 7,
            ])
            ->assertRedirect();

        $rental = Rental::query()->firstOrFail();

        $this->assertSame($effectiveTariff->id, $rental->tarif_desa_id);
        $this->assertSame('Kramat', $rental->desa);
        $this->assertSame(33000, $rental->harga_per_karung);
        $this->assertSame(231000, $rental->total_biaya);
    }

    public function test_supervisor_harvest_completion_rejects_request_village_without_tariff_even_when_another_village_has_one(): void
    {
        $this->travelTo('2026-03-15 09:00:00');
        [$supervisor, $harvestRequest] = $this->scheduledHarvest('Kramat');

        VillageTariff::factory()->create([
            'desa' => 'Panjaratan',
            'harga_per_karung' => 25000,
            'berlaku_mulai' => '2026-01-01',
        ]);

        $this->actingAs($supervisor)
            ->from(route('supervisor.harvests.schedule'))
            ->patch(route('supervisor.harvests.complete', $harvestRequest), [
                'tanggal_panen' => '2026-03-15',
                'jumlah_karung' => 7,
            ])
            ->assertRedirect(route('supervisor.harvests.schedule'))
            ->assertSessionHasErrors('tanggal_panen');

        $this->assertSame(HarvestRequest::STATUS_SCHEDULED, $harvestRequest->refresh()->status);
        $this->assertDatabaseCount('transaksi_penyewaan', 0);
    }

    /**
     * @return array{0: User, 1: HarvestRequest}
     */
    private function scheduledHarvest(string $desa): array
    {
        $supervisor = User::factory()->create(['peran' => User::ROLE_SUPERVISOR, 'aktif' => true]);
        $farmer = User::factory()->create(['peran' => User::ROLE_FARMER, 'desa' => $desa]);
        $operator = User::factory()->create(['peran' => User::ROLE_OPERATOR, 'aktif' => true]);
        $helper = User::factory()->create(['peran' => User::ROLE_HELPER, 'aktif' => true]);
        $machine = Machine::factory()->create(['status' => Machine::STATUS_AVAILABLE]);

        $harvestRequest = HarvestRequest::factory()->create([
            'petani_id' => $farmer->id,
            'desa' => $desa,
            'status' => HarvestRequest::STATUS_SCHEDULED,
            'pengawas_id' => $supervisor->id,
            'operator_id' => $operator->id,
            'pembantu_id' => $helper->id,
            'alat_id' => $machine->id,
            'dijadwalkan_pada' => '2026-03-14 09:00:00',
            'disepakati_pada' => '2026-03-14 09:00:00',
        ]);

        return [$supervisor, $harvestRequest];
    }
}
