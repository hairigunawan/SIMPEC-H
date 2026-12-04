<?php

namespace Tests\Feature;

use App\Models\Machine;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AdminMachineControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_adds_and_updates_machine_inventory(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->post(route('admin.machines.store'), [
                'asset_code' => 'CH-001',
                'name' => 'Combine Harvester Utama',
                'model' => 'Model A',
                'status' => Machine::STATUS_AVAILABLE,
                'notes' => 'Unit pertama',
            ])
            ->assertRedirect(route('admin.machines.index'));

        $machine = Machine::query()->where('asset_code', 'CH-001')->firstOrFail();
        $this->assertModelExists($machine);

        $this->actingAs($admin)
            ->put(route('admin.machines.update', $machine), [
                'asset_code' => 'CH-001',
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
