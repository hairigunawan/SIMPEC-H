<?php

namespace Tests\Feature;

use App\Models\Machine;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AdminMachineControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_machine_page_shows_complete_inventory_fields(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->get(route('admin.machines.index'))
            ->assertOk()
            ->assertSee('ID/Kode unit')
            ->assertSee('Model/Tipe')
            ->assertSee('Nomor seri mesin')
            ->assertSee('Nomor rangka')
            ->assertSee('Tahun pengadaan')
            ->assertSee('Sumber pengadaan');
    }

    public function test_admin_adds_and_updates_machine_inventory(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->post(route('admin.machines.store'), [
                'unit_code' => 'CH-001',
                'name' => 'Combine Harvester Utama',
                'model' => 'Model A',
                'machine_serial_number' => 'MESIN-001',
                'chassis_serial_number' => 'RANGKA-001',
                'acquisition_year' => 2024,
                'acquisition_source' => 'APBDes',
                'status' => Machine::STATUS_AVAILABLE,
                'notes' => 'Unit pertama',
            ])
            ->assertRedirect(route('admin.machines.index'));

        $machine = Machine::query()->where('unit_code', 'CH-001')->firstOrFail();
        $this->assertModelExists($machine);
        $this->assertSame('MESIN-001', $machine->machine_serial_number);
        $this->assertSame('RANGKA-001', $machine->chassis_serial_number);
        $this->assertSame(2024, $machine->acquisition_year);
        $this->assertSame('APBDes', $machine->acquisition_source);

        $this->actingAs($admin)
            ->put(route('admin.machines.update', $machine), [
                'unit_code' => 'CH-001',
                'name' => 'Combine Harvester Utama',
                'model' => 'Model A',
                'status' => Machine::STATUS_MAINTENANCE,
                'notes' => 'Sedang dirawat',
            ])
            ->assertRedirect(route('admin.machines.index'));

        $this->assertDatabaseHas('machines', [
            'id' => $machine->id,
            'status' => Machine::STATUS_MAINTENANCE,
            'notes' => 'Sedang dirawat',
        ]);
    }
}
