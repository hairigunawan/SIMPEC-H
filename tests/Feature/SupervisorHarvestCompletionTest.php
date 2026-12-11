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
                'harvest_date' => now()->toDateString(),
                'harvest_kg' => 1250.5,
                'bag_count' => 25,
                'notes' => 'Panen lancar',
            ])
            ->assertRedirect();

        $this->assertSame(HarvestRequest::STATUS_COMPLETED, $harvestRequest->refresh()->status);

        $this->assertDatabaseHas('rentals', [
            'harvest_request_id' => $harvestRequest->id,
            'farmer_id' => $harvestRequest->farmer_id,
            'supervisor_id' => $supervisor->id,
            'operator_id' => $harvestRequest->operator_id,
            'helper_id' => $harvestRequest->helper_id,
            'machine_id' => $harvestRequest->machine_id,
            'created_by' => $supervisor->id,
            'village' => 'Penjaratan',
            'bag_count' => 25,
            'price_per_bag' => 25000,
            'total_amount' => 625000,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);
    }

    public function test_supervisor_cannot_complete_another_supervisors_request(): void
    {
        [, $harvestRequest] = $this->scheduledHarvest();
        $otherSupervisor = User::factory()->create(['role' => User::ROLE_SUPERVISOR, 'is_active' => true]);

        $this->actingAs($otherSupervisor)
            ->patch(route('supervisor.harvests.complete', $harvestRequest), [
                'harvest_date' => now()->toDateString(),
                'harvest_kg' => 1000,
                'bag_count' => 20,
            ])
            ->assertForbidden();

        $this->assertSame(HarvestRequest::STATUS_SCHEDULED, $harvestRequest->refresh()->status);
        $this->assertDatabaseCount('rentals', 0);
    }

    public function test_non_scheduled_request_cannot_be_completed(): void
    {
        $supervisor = User::factory()->create(['role' => User::ROLE_SUPERVISOR, 'is_active' => true]);
        $harvestRequest = HarvestRequest::factory()->create([
            'supervisor_id' => $supervisor->id,
            'status' => HarvestRequest::STATUS_PENDING,
        ]);

        $this->actingAs($supervisor)
            ->patch(route('supervisor.harvests.complete', $harvestRequest), [
                'harvest_date' => now()->toDateString(),
                'harvest_kg' => 1000,
                'bag_count' => 20,
            ])
            ->assertStatus(409);

        $this->assertDatabaseCount('rentals', 0);
    }

    public function test_completion_requires_a_village_tariff(): void
    {
        [$supervisor, $harvestRequest] = $this->scheduledHarvest(createTariff: false);

        $this->actingAs($supervisor)
            ->patch(route('supervisor.harvests.complete', $harvestRequest), [
                'harvest_date' => now()->toDateString(),
                'harvest_kg' => 1000,
                'bag_count' => 20,
            ])
            ->assertSessionHasErrors('harvest_date');

        $this->assertSame(HarvestRequest::STATUS_SCHEDULED, $harvestRequest->refresh()->status);
        $this->assertDatabaseCount('rentals', 0);
    }

    /**
     * @return array{0: User, 1: HarvestRequest}
     */
    private function scheduledHarvest(bool $createTariff = true): array
    {
        $supervisor = User::factory()->create(['role' => User::ROLE_SUPERVISOR, 'is_active' => true]);
        $farmer = User::factory()->create(['role' => User::ROLE_FARMER, 'desa' => 'Penjaratan']);
        $operator = User::factory()->create(['role' => User::ROLE_OPERATOR, 'is_active' => true]);
        $helper = User::factory()->create(['role' => User::ROLE_HELPER, 'is_active' => true]);
        $machine = Machine::factory()->create(['status' => Machine::STATUS_AVAILABLE]);

        if ($createTariff) {
            VillageTariff::factory()->create([
                'village' => 'Penjaratan',
                'price_per_bag' => 25000,
                'effective_from' => now()->subDay()->toDateString(),
            ]);
        }

        $harvestRequest = HarvestRequest::factory()->create([
            'farmer_id' => $farmer->id,
            'village' => 'Penjaratan',
            'status' => HarvestRequest::STATUS_SCHEDULED,
            'supervisor_id' => $supervisor->id,
            'operator_id' => $operator->id,
            'helper_id' => $helper->id,
            'machine_id' => $machine->id,
            'scheduled_at' => now()->subDay(),
            'agreed_at' => now()->subDay(),
        ]);

        return [$supervisor, $harvestRequest];
    }
}
