<?php

namespace Tests\Feature;

use App\Models\HarvestRequest;
use App\Models\Machine;
use App\Models\Rental;
use App\Models\User;
use App\Models\VillageTariff;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class SupervisorHarvestCompletionTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_supervisor_completes_scheduled_harvest_and_creates_rental(): void
    {
        [$supervisor, $harvestRequest] = $this->scheduledHarvest();

        $this->actingAs($supervisor)
            ->patch(route('supervisor.harvests.complete', $harvestRequest), [
                'tanggal_panen' => now()->toDateString(),
                'jumlah_karung' => 25,
                'catatan' => 'Panen lancar',
            ])
            ->assertRedirect();

        $this->assertSame(HarvestRequest::STATUS_COMPLETED, $harvestRequest->refresh()->status);

        $this->assertDatabaseHas('transaksi_penyewaan', [
            'pengajuan_penyewaan_id' => $harvestRequest->id,
            'petani_id' => $harvestRequest->petani_id,
            'pengawas_id' => $supervisor->id,
            'operator_id' => $harvestRequest->operator_id,
            'pembantu_id' => $harvestRequest->pembantu_id,
            'alat_id' => $harvestRequest->alat_id,
            'dibuat_oleh' => $supervisor->id,
            'desa' => 'Panjaratan',
            'jumlah_karung' => 25,
            'harga_per_karung' => 25000,
            'total_biaya' => 625000,
            'status_pembayaran' => Rental::PAYMENT_UNPAID,
            'catatan' => 'Panen lancar',
        ]);
    }

    public function test_supervisor_cannot_complete_another_supervisors_request(): void
    {
        [, $harvestRequest] = $this->scheduledHarvest();
        $otherSupervisor = User::factory()->create(['peran' => User::ROLE_SUPERVISOR, 'aktif' => true]);

        $this->actingAs($otherSupervisor)
            ->patch(route('supervisor.harvests.complete', $harvestRequest), [
                'tanggal_panen' => now()->toDateString(),
                'jumlah_karung' => 20,
            ])
            ->assertForbidden();

        $this->assertSame(HarvestRequest::STATUS_SCHEDULED, $harvestRequest->refresh()->status);
        $this->assertDatabaseCount('transaksi_penyewaan', 0);
    }

    public function test_non_scheduled_request_cannot_be_completed(): void
    {
        $supervisor = User::factory()->create(['peran' => User::ROLE_SUPERVISOR, 'aktif' => true]);
        $harvestRequest = HarvestRequest::factory()->create([
            'pengawas_id' => $supervisor->id,
            'status' => HarvestRequest::STATUS_PENDING,
        ]);

        $this->actingAs($supervisor)
            ->patch(route('supervisor.harvests.complete', $harvestRequest), [
                'tanggal_panen' => now()->toDateString(),
                'jumlah_karung' => 20,
            ])
            ->assertStatus(409);

        $this->assertDatabaseCount('transaksi_penyewaan', 0);
    }

    public function test_completion_requires_a_village_tariff(): void
    {
        [$supervisor, $harvestRequest] = $this->scheduledHarvest(createTariff: false);

        $this->actingAs($supervisor)
            ->patch(route('supervisor.harvests.complete', $harvestRequest), [
                'tanggal_panen' => now()->toDateString(),
                'jumlah_karung' => 20,
            ])
            ->assertSessionHasErrors('tanggal_panen');

        $this->assertSame(HarvestRequest::STATUS_SCHEDULED, $harvestRequest->refresh()->status);
        $this->assertDatabaseCount('transaksi_penyewaan', 0);
    }

    /**
     * @return array{0: User, 1: HarvestRequest}
     */
    private function scheduledHarvest(bool $createTariff = true): array
    {
        $supervisor = User::factory()->create(['peran' => User::ROLE_SUPERVISOR, 'aktif' => true]);
        $farmer = User::factory()->create(['peran' => User::ROLE_FARMER, 'desa' => 'Panjaratan']);
        $operator = User::factory()->create(['peran' => User::ROLE_OPERATOR, 'aktif' => true]);
        $helper = User::factory()->create(['peran' => User::ROLE_HELPER, 'aktif' => true]);
        $machine = Machine::factory()->create(['status' => Machine::STATUS_AVAILABLE]);

        if ($createTariff) {
            VillageTariff::factory()->create([
                'desa' => 'Panjaratan',
                'harga_per_karung' => 25000,
                'berlaku_mulai' => now()->subDay()->toDateString(),
            ]);
        }

        $harvestRequest = HarvestRequest::factory()->create([
            'petani_id' => $farmer->id,
            'desa' => 'Panjaratan',
            'status' => HarvestRequest::STATUS_SCHEDULED,
            'pengawas_id' => $supervisor->id,
            'operator_id' => $operator->id,
            'pembantu_id' => $helper->id,
            'alat_id' => $machine->id,
            'dijadwalkan_pada' => now()->subDay(),
            'disepakati_pada' => now()->subDay(),
        ]);

        return [$supervisor, $harvestRequest];
    }
}
