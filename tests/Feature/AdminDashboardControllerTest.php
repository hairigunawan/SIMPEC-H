<?php

namespace Tests\Feature;

use App\Models\Machine;
use App\Models\Rental;
use App\Models\User;
use App\Models\VillageTariff;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AdminDashboardControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_dashboard_counts_people_equipment_income_and_rentals_by_harvest_year(): void
    {
        $this->travelTo('2026-12-02 12:00:00');
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $farmer = User::factory()->create(['role' => User::ROLE_FARMER]);
        $supervisor = User::factory()->create(['role' => User::ROLE_SUPERVISOR]);
        $operator = User::factory()->create(['role' => User::ROLE_OPERATOR]);
        $helper = User::factory()->create(['role' => User::ROLE_HELPER]);
        $machine = Machine::factory()->create();
        $tariff = VillageTariff::factory()->create();

        Rental::factory()->create([
            'farmer_id' => $farmer->id,
            'village_tariff_id' => $tariff->id,
            'supervisor_id' => $supervisor->id,
            'operator_id' => $operator->id,
            'helper_id' => $helper->id,
            'machine_id' => $machine->id,
            'created_by' => $admin->id,
            'harvest_date' => '2026-03-10',
            'payment_status' => Rental::PAYMENT_PAID,
            'total_amount' => 350000,
            'paid_by' => $supervisor->id,
            'paid_at' => '2026-03-11 10:00:00',
        ]);
        Rental::factory()->create([
            'farmer_id' => $farmer->id,
            'village_tariff_id' => $tariff->id,
            'supervisor_id' => $supervisor->id,
            'operator_id' => $operator->id,
            'helper_id' => $helper->id,
            'machine_id' => $machine->id,
            'created_by' => $admin->id,
            'harvest_date' => '2026-04-10',
            'payment_status' => Rental::PAYMENT_UNPAID,
            'total_amount' => 100000,
            'paid_by' => null,
            'paid_at' => null,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Jumlah petani')
            ->assertSee('Jumlah staf')
            ->assertSee('Jumlah alat')
            ->assertSee('Rp 350.000')
            ->assertSee('Jumlah penyewaan per tahun')
            ->assertSee('2 penyewaan pada 2026');
    }
}
