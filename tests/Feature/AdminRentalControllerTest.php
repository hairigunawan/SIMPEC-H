<?php

namespace Tests\Feature;

use App\Models\Machine;
use App\Models\Rental;
use App\Models\User;
use App\Models\VillageTariff;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AdminRentalControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_records_rental_at_effective_village_rate_and_keeps_cost_snapshot(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $farmer = User::factory()->create(['role' => User::ROLE_FARMER, 'desa' => 'Penjaratan']);
        $supervisor = User::factory()->create(['role' => User::ROLE_SUPERVISOR]);
        $operator = User::factory()->create(['role' => User::ROLE_OPERATOR]);
        $helper = User::factory()->create(['role' => User::ROLE_HELPER]);
        $machine = Machine::factory()->create();
        $tariff = VillageTariff::factory()->create([
            'village' => 'Penjaratan',
            'price_per_bag' => 25000,
            'effective_from' => '2026-01-01',
            'created_by' => $admin->id,
        ]);

        $response = $this->actingAs($admin)->post(route('admin.rentals.store'), [
            'farmer_id' => $farmer->id,
            'supervisor_id' => $supervisor->id,
            'operator_id' => $operator->id,
            'helper_id' => $helper->id,
            'machine_id' => $machine->id,
            'harvest_date' => '2026-03-10',
            'harvest_kg' => '1250.75',
            'bag_count' => 12,
        ]);

        $response->assertRedirect(route('admin.rentals.index'));

        $rental = Rental::query()->firstOrFail();
        $this->assertSame(25000, $rental->price_per_bag);
        $this->assertSame(300000, $rental->total_amount);
        $this->assertSame(Rental::PAYMENT_UNPAID, $rental->payment_status);
        $this->assertSame($tariff->id, $rental->village_tariff_id);

        $this->put(route('admin.tariffs.update', $tariff), [
            'village' => 'Penjaratan',
            'price_per_bag' => 30000,
            'supervisor_share' => 1000,
            'operator_share' => 4000,
            'helper_share' => 2000,
            'effective_from' => '2026-01-01',
        ])->assertRedirect(route('admin.tariffs.index'));

        $this->assertSame(30000, $tariff->refresh()->price_per_bag);
        $this->assertSame(25000, $rental->refresh()->price_per_bag);
        $this->assertSame(300000, $rental->total_amount);
    }

    public function test_admin_cannot_create_rental_without_effective_village_rate(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $farmer = User::factory()->create(['role' => User::ROLE_FARMER, 'desa' => 'Penjaratan']);
        $supervisor = User::factory()->create(['role' => User::ROLE_SUPERVISOR]);
        $operator = User::factory()->create(['role' => User::ROLE_OPERATOR]);
        $helper = User::factory()->create(['role' => User::ROLE_HELPER]);
        $machine = Machine::factory()->create();

        $this->actingAs($admin)
            ->from(route('admin.rentals.create'))
            ->post(route('admin.rentals.store'), [
                'farmer_id' => $farmer->id,
                'supervisor_id' => $supervisor->id,
                'operator_id' => $operator->id,
                'helper_id' => $helper->id,
                'machine_id' => $machine->id,
                'harvest_date' => '2026-03-10',
                'harvest_kg' => '1250',
                'bag_count' => 12,
            ])
            ->assertRedirect(route('admin.rentals.create'))
            ->assertSessionHasErrors('harvest_date');

        $this->assertDatabaseCount('rentals', 0);
    }
}
