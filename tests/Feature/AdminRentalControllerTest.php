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

    public function test_admin_rental_index_searches_by_farmer(): void
    {
        $this->travelTo('2026-12-02 12:00:00');
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $matchingFarmer = User::factory()->create([
            'role' => User::ROLE_FARMER,
            'nama_lengkap' => 'Sari Penyewaan Lunas',
        ]);
        $otherFarmer = User::factory()->create([
            'role' => User::ROLE_FARMER,
            'nama_lengkap' => 'Budi Penyewaan Lunas',
        ]);

        Rental::factory()->create([
            'farmer_id' => $matchingFarmer->id,
            'harvest_date' => '2026-03-10',
            'payment_status' => Rental::PAYMENT_PAID,
            'bag_count' => 12,
            'total_amount' => 420000,
            'paid_at' => '2026-03-12 09:00:00',
        ]);
        Rental::factory()->create([
            'farmer_id' => $otherFarmer->id,
            'harvest_date' => '2026-03-11',
            'payment_status' => Rental::PAYMENT_PAID,
            'bag_count' => 8,
            'total_amount' => 280000,
            'paid_at' => '2026-03-12 09:00:00',
        ]);
        Rental::factory()->create([
            'farmer_id' => $matchingFarmer->id,
            'harvest_date' => '2026-03-12',
            'payment_status' => Rental::PAYMENT_UNPAID,
            'bag_count' => 5,
            'total_amount' => 175000,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.rentals.index', ['year' => 2026, 'search' => 'Sari']))
            ->assertOk()
            ->assertSee('Sari Penyewaan Lunas')
            ->assertDontSee('Budi Penyewaan Lunas</p>', false)
            ->assertViewHas('rentals', fn ($rentals): bool => $rentals->total() === 2)
            ->assertViewHas('summary', fn ($summary): bool => (int) $summary->rental_count === 2
                && (int) $summary->total_bags === 17
                && (int) $summary->total_income === 595000);
    }
}
