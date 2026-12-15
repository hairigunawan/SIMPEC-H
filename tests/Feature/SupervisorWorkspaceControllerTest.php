<?php

namespace Tests\Feature;

use App\Models\HarvestRequest;
use App\Models\Machine;
use App\Models\MachineExpense;
use App\Models\Rental;
use App\Models\User;
use App\Models\VillageTariff;
use Database\Seeders\DemoSupervisorSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class SupervisorWorkspaceControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_supervisor_can_open_workspace_pages(): void
    {
        $supervisor = User::factory()->create(['role' => User::ROLE_SUPERVISOR]);

        $this->actingAs($supervisor)
            ->get(route('supervisor.dashboard'))
            ->assertOk();

        $this->get(route('supervisor.harvests.index'))->assertOk();
        $this->get(route('supervisor.harvests.schedule'))->assertOk();
        $this->get(route('supervisor.finance.index'))->assertOk();
        $this->get(route('supervisor.machines.index'))->assertOk();
        $this->get(route('supervisor.staff.index'))->assertOk();
    }

    public function test_demo_supervisor_seeder_creates_consistent_workspace_data(): void
    {
        $this->seed(DemoSupervisorSeeder::class);

        $supervisor = User::query()->where('email', 'maya.supervisor@simpec.test')->firstOrFail();

        $this->assertSame(1, Machine::query()->where('unit_code', 'MCH-001')->count());
        $this->assertSame(4, Rental::query()->where('supervisor_id', $supervisor->id)->count());
        $this->assertSame(1, HarvestRequest::query()->where('supervisor_id', $supervisor->id)->where('status', HarvestRequest::STATUS_SCHEDULED)->count());

        $this->actingAs($supervisor)
            ->get(route('supervisor.dashboard'))
            ->assertOk()
            ->assertSee('Maya Lindqvist')
            ->assertSee('Unit Combine');

        $this->get(route('supervisor.harvests.schedule'))
            ->assertOk()
            ->assertSee('Jadwal pemanenan');
    }

    public function test_supervisor_dashboard_shows_financial_summary_and_empty_payout_state(): void
    {
        $supervisor = User::factory()->create(['role' => User::ROLE_SUPERVISOR]);
        $farmer = User::factory()->create([
            'role' => User::ROLE_FARMER,
            'no_hp' => null,
            'is_active' => true,
        ]);
        $tariff = VillageTariff::factory()->create([
            'village' => 'Penjaratan',
            'price_per_bag' => 35000,
            'supervisor_share' => 2000,
            'operator_share' => 5000,
            'helper_share' => 4000,
        ]);

        Rental::factory()->create([
            'farmer_id' => $farmer->id,
            'village_tariff_id' => $tariff->id,
            'supervisor_id' => $supervisor->id,
            'village' => 'Penjaratan',
            'harvest_date' => now()->toDateString(),
            'bag_count' => 42,
            'price_per_bag' => 35000,
            'total_amount' => 1470000,
            'payment_status' => Rental::PAYMENT_PAID,
            'paid_at' => now(),
        ]);

        Rental::factory()->create([
            'farmer_id' => $farmer->id,
            'village_tariff_id' => $tariff->id,
            'supervisor_id' => $supervisor->id,
            'village' => 'Penjaratan',
            'harvest_date' => now()->subDays(40)->toDateString(),
            'bag_count' => 38,
            'price_per_bag' => 35000,
            'total_amount' => 1330000,
            'payment_status' => Rental::PAYMENT_UNPAID,
        ]);

        $this->actingAs($supervisor)
            ->get(route('supervisor.dashboard'))
            ->assertOk()
            ->assertSee('Rp1.330.000')
            ->assertSee('Rp1.470.000')
            ->assertSee('Rp1.008.000')
            ->assertSee('Terlambat')
            ->assertSee('Pencatatan penyaluran belum tersedia');
    }

    public function test_farmer_can_submit_harvest_request(): void
    {
        $farmer = User::factory()->create([
            'role' => User::ROLE_FARMER,
            'desa' => 'Penjaratan',
            'is_active' => true,
        ]);

        $this->actingAs($farmer)
            ->post(route('farmer.harvests.store'), [
                'preferred_date' => now()->addDays(3)->toDateString(),
                'estimated_kg' => 1500,
                'estimated_bag_count' => 25,
                'notes' => 'Lahan dekat jalan desa',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('harvest_requests', [
            'farmer_id' => $farmer->id,
            'village' => 'Penjaratan',
            'status' => HarvestRequest::STATUS_PENDING,
            'estimated_bag_count' => 25,
            'estimated_kg' => 1500,
        ]);
    }

    public function test_supervisor_approves_request_and_creates_schedule(): void
    {
        $supervisor = User::factory()->create(['role' => User::ROLE_SUPERVISOR, 'is_active' => true]);
        $farmer = User::factory()->create(['role' => User::ROLE_FARMER, 'desa' => 'Penjaratan']);
        $operator = User::factory()->create(['role' => User::ROLE_OPERATOR, 'is_active' => true]);
        $helper = User::factory()->create(['role' => User::ROLE_HELPER, 'is_active' => true]);
        $machine = Machine::factory()->create(['status' => Machine::STATUS_AVAILABLE]);
        $request = HarvestRequest::query()->create([
            'farmer_id' => $farmer->id,
            'village' => 'Penjaratan',
            'preferred_date' => now()->addDays(2)->toDateString(),
            'estimated_bag_count' => 20,
            'status' => HarvestRequest::STATUS_PENDING,
        ]);

        $this->actingAs($supervisor)
            ->patch(route('supervisor.harvests.approve', $request), [
                'operator_id' => $operator->id,
                'helper_id' => $helper->id,
                'machine_id' => $machine->id,
                'scheduled_at' => now()->addDays(2)->format('Y-m-d H:i:s'),
                'decision_notes' => 'Disepakati petani',
            ])
            ->assertRedirect();

        $this->assertSame(HarvestRequest::STATUS_SCHEDULED, $request->refresh()->status);
        $this->assertSame($supervisor->id, $request->supervisor_id);
        $this->assertSame($machine->id, $request->machine_id);
    }

    public function test_supervisor_creates_and_updates_calendar_schedule(): void
    {
        $supervisor = User::factory()->create(['role' => User::ROLE_SUPERVISOR, 'is_active' => true]);
        $farmer = User::factory()->create(['role' => User::ROLE_FARMER, 'desa' => 'Penjaratan', 'is_active' => true]);
        $operator = User::factory()->create(['role' => User::ROLE_OPERATOR, 'is_active' => true]);
        $helper = User::factory()->create(['role' => User::ROLE_HELPER, 'is_active' => true]);
        $machine = Machine::factory()->create(['status' => Machine::STATUS_AVAILABLE]);

        $this->actingAs($supervisor)
            ->get(route('supervisor.harvests.schedule'))
            ->assertOk()
            ->assertSee('Tambah jadwal pemanenan')
            ->assertSee('operator')
            ->assertSee('pembantu')
            ->assertSee('Agenda')
            ->assertSee('calendar-agenda', false)
            ->assertSee('Jadwal terpilih')
            ->assertDontSee('Daftar jadwal');

        $this->post(route('supervisor.harvests.schedule.store'), [
            'farmer_id' => $farmer->id,
            'operator_id' => $operator->id,
            'helper_id' => $helper->id,
            'machine_id' => $machine->id,
            'scheduled_at' => now()->addDays(2)->format('Y-m-d H:i:s'),
            'decision_notes' => 'Disepakati melalui kalender',
        ])
            ->assertRedirect(route('supervisor.harvests.schedule'));

        $schedule = HarvestRequest::query()->where('farmer_id', $farmer->id)->firstOrFail();

        $this->actingAs($supervisor)
            ->patch(route('supervisor.harvests.schedule.update', $schedule), [
                'operator_id' => $operator->id,
                'helper_id' => $helper->id,
                'machine_id' => $machine->id,
                'scheduled_at' => now()->addDays(3)->format('Y-m-d H:i:s'),
            ])
            ->assertRedirect();

        $this->assertSame(HarvestRequest::STATUS_SCHEDULED, $schedule->refresh()->status);
        $this->assertSame($operator->id, $schedule->operator_id);
        $this->assertSame($helper->id, $schedule->helper_id);
        $this->assertSame($machine->id, $schedule->machine_id);
    }

    public function test_supervisor_records_machine_expense_and_status(): void
    {
        $supervisor = User::factory()->create(['role' => User::ROLE_SUPERVISOR, 'is_active' => true]);
        $machine = Machine::factory()->create(['status' => Machine::STATUS_AVAILABLE]);

        $this->actingAs($supervisor)
            ->post(route('supervisor.machines.expense'), [
                'machine_id' => $machine->id,
                'type' => MachineExpense::TYPE_REPAIR,
                'expense_date' => now()->toDateString(),
                'amount' => 750000,
                'description' => 'Ganti rantai',
            ])
            ->assertRedirect();

        $this->actingAs($supervisor)
            ->patch(route('supervisor.machines.status', $machine), [
                'status' => Machine::STATUS_MAINTENANCE,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('machine_expenses', [
            'machine_id' => $machine->id,
            'amount' => 750000,
            'type' => MachineExpense::TYPE_REPAIR,
        ]);
        $this->assertSame(Machine::STATUS_MAINTENANCE, $machine->refresh()->status);
    }

    public function test_admin_cannot_open_supervisor_workspace(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->get(route('supervisor.dashboard'))
            ->assertForbidden();
    }

    public function test_supervisor_finance_only_contains_assigned_rentals(): void
    {
        $supervisor = User::factory()->create(['role' => User::ROLE_SUPERVISOR, 'is_active' => true]);
        $otherSupervisor = User::factory()->create(['role' => User::ROLE_SUPERVISOR, 'is_active' => true]);
        $tariff = VillageTariff::factory()->create();
        Rental::factory()->create([
            'supervisor_id' => $supervisor->id,
            'village_tariff_id' => $tariff->id,
            'farmer_id' => User::factory()->create(['role' => User::ROLE_FARMER])->id,
            'payment_status' => Rental::PAYMENT_UNPAID,
            'total_amount' => 111111,
        ]);
        Rental::factory()->create([
            'supervisor_id' => $otherSupervisor->id,
            'village_tariff_id' => $tariff->id,
            'farmer_id' => User::factory()->create(['role' => User::ROLE_FARMER])->id,
            'payment_status' => Rental::PAYMENT_UNPAID,
            'total_amount' => 999999,
        ]);

        $this->actingAs($supervisor)
            ->get(route('supervisor.finance.index'))
            ->assertOk()
            ->assertSee('Rp 111.111')
            ->assertDontSee('Rp 999.999');
    }
}
