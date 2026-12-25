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
        $admin = User::factory()->create(['peran' => User::ROLE_ADMIN]);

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
        $admin = User::factory()->create(['peran' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->post(route('admin.machines.store'), [
                'kode_unit' => 'CH-001',
                'nama' => 'Combine Harvester Utama',
                'model' => 'Model A',
                'nomor_seri_mesin' => 'MESIN-001',
                'nomor_seri_rangka' => 'RANGKA-001',
                'tahun_perolehan' => 2024,
                'sumber_perolehan' => 'APBDes',
                'status' => Machine::STATUS_AVAILABLE,
                'catatan' => 'Unit pertama',
            ])
            ->assertRedirect(route('admin.machines.index'));

        $machine = Machine::query()->where('kode_unit', 'CH-001')->firstOrFail();
        $this->assertModelExists($machine);
        $this->assertSame('MESIN-001', $machine->nomor_seri_mesin);
        $this->assertSame('RANGKA-001', $machine->nomor_seri_rangka);
        $this->assertSame(2024, $machine->tahun_perolehan);
        $this->assertSame('APBDes', $machine->sumber_perolehan);

        $this->actingAs($admin)
            ->put(route('admin.machines.update', $machine), [
                'kode_unit' => 'CH-001',
                'nama' => 'Combine Harvester Utama',
                'model' => 'Model A',
                'status' => Machine::STATUS_MAINTENANCE,
                'catatan' => 'Sedang dirawat',
            ])
            ->assertRedirect(route('admin.machines.index'));

        $this->assertDatabaseHas('alat_combine_harvester', [
            'id' => $machine->id,
            'status' => Machine::STATUS_MAINTENANCE,
            'catatan' => 'Sedang dirawat',
        ]);
    }
}
