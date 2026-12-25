<?php

namespace Tests\Feature;

use App\Models\Machine;
use App\Models\TutupHariKerja;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class MachineV2FieldsTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_stores_and_updates_machine_pool_coordinates(): void
    {
        $admin = User::factory()->create(['peran' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->post(route('admin.machines.store'), [
                'kode_unit' => 'CH-POOL',
                'nama' => 'Combine Pool',
                'status' => Machine::STATUS_AVAILABLE,
                'lintang_pangkalan' => '-3.76595003',
                'bujur_pangkalan' => '114.6955115',
            ])
            ->assertRedirect(route('admin.machines.index'));

        $machine = Machine::query()->where('kode_unit', 'CH-POOL')->firstOrFail();

        $this->assertSame('-3.76595003', $machine->lintang_pangkalan);
        $this->assertSame('114.69551150', $machine->bujur_pangkalan);

        $this->actingAs($admin)
            ->put(route('admin.machines.update', $machine), [
                'kode_unit' => 'CH-POOL',
                'nama' => 'Combine Pool',
                'status' => Machine::STATUS_MAINTENANCE,
                'lintang_pangkalan' => '-3.78159164',
                'bujur_pangkalan' => '114.70000000',
            ])
            ->assertRedirect(route('admin.machines.index'));

        $machine->refresh();

        $this->assertSame('-3.78159164', $machine->lintang_pangkalan);
        $this->assertSame('114.70000000', $machine->bujur_pangkalan);
    }

    public function test_machine_pool_coordinates_are_validated_as_a_pair_and_within_bounds(): void
    {
        $admin = User::factory()->create(['peran' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->from(route('admin.machines.index'))
            ->post(route('admin.machines.store'), [
                'kode_unit' => 'CH-BAD-1',
                'nama' => 'Combine Salah',
                'status' => Machine::STATUS_AVAILABLE,
                'lintang_pangkalan' => '91',
                'bujur_pangkalan' => '114.6955115',
            ])
            ->assertRedirect(route('admin.machines.index'))
            ->assertSessionHasErrors('lintang_pangkalan');

        $this->actingAs($admin)
            ->from(route('admin.machines.index'))
            ->post(route('admin.machines.store'), [
                'kode_unit' => 'CH-BAD-2',
                'nama' => 'Combine Tanpa Pasangan',
                'status' => Machine::STATUS_AVAILABLE,
                'lintang_pangkalan' => '-3.76595003',
            ])
            ->assertRedirect(route('admin.machines.index'))
            ->assertSessionHasErrors('bujur_pangkalan');

        $this->assertDatabaseCount('alat_combine_harvester', 0);
    }

    public function test_admin_machine_page_shows_pool_coordinate_fields(): void
    {
        $admin = User::factory()->create(['peran' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->get(route('admin.machines.index'))
            ->assertOk()
            ->assertSee('Latitude pool')
            ->assertSee('Longitude pool');
    }

    public function test_supervisor_records_daily_closing_with_server_computed_total(): void
    {
        $supervisor = User::factory()->create(['peran' => User::ROLE_SUPERVISOR, 'aktif' => true]);
        $machine = Machine::factory()->create([
            'status' => Machine::STATUS_AVAILABLE,
            'lintang_pangkalan' => '-3.76595003',
            'bujur_pangkalan' => '114.6955115',
        ]);

        $this->actingAs($supervisor)
            ->post(route('supervisor.machines.tutup-hari-kerja'), [
                'alat_id' => $machine->id,
                'tanggal' => now()->toDateString(),
                'liter_bbm' => 25.5,
                'harga_per_liter' => 12000,
                'lintang' => '-3.7659500',
                'bujur' => '114.6955115',
                'jumlah_karung' => 42,
            ])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $closing = TutupHariKerja::query()->firstOrFail();

        $this->assertSame('25.50', $closing->liter_bbm);
        $this->assertSame(12000, $closing->harga_per_liter);
        $this->assertSame(306000, $closing->total_biaya);
        $this->assertSame($supervisor->id, $closing->dicatat_oleh);
        $this->assertSame(42, $closing->jumlah_karung);
        $this->assertSame('-3.7659500', $closing->lintang);
        $this->assertSame('114.6955115', $closing->bujur);

        $this->actingAs($supervisor)
            ->get(route('supervisor.machines.index'))
            ->assertOk()
            ->assertSee('closing-create-dialog', false)
            ->assertSee('machine-detail-'.$machine->id, false)
            ->assertSee('Liter BBM')
            ->assertSee('25,50 L')
            ->assertSee('Rp 306.000')
            ->assertSee('-3.7659500, 114.6955115');
    }

    public function test_daily_closing_rejects_invalid_fuel_and_duplicate_machine_date(): void
    {
        $supervisor = User::factory()->create(['peran' => User::ROLE_SUPERVISOR, 'aktif' => true]);
        $machine = Machine::factory()->create(['status' => Machine::STATUS_AVAILABLE]);
        $payload = [
            'alat_id' => $machine->id,
            'tanggal' => now()->toDateString(),
            'liter_bbm' => 25.5,
            'harga_per_liter' => 12000,
            'lintang' => '-3.7659500',
            'bujur' => '114.6955115',
            'jumlah_karung' => 42,
        ];

        $this->actingAs($supervisor)
            ->post(route('supervisor.machines.tutup-hari-kerja'), [...$payload, 'liter_bbm' => 0])
            ->assertSessionHasErrors('liter_bbm');

        $this->assertDatabaseCount('tutup_hari_kerja', 0);

        $this->actingAs($supervisor)
            ->post(route('supervisor.machines.tutup-hari-kerja'), $payload)
            ->assertRedirect();

        $this->actingAs($supervisor)
            ->post(route('supervisor.machines.tutup-hari-kerja'), $payload)
            ->assertSessionHasErrors('tanggal');

        $this->assertDatabaseCount('tutup_hari_kerja', 1);
    }

    public function test_daily_closing_requires_coordinates(): void
    {
        $supervisor = User::factory()->create(['peran' => User::ROLE_SUPERVISOR, 'aktif' => true]);
        $machine = Machine::factory()->create(['status' => Machine::STATUS_AVAILABLE]);

        $this->actingAs($supervisor)
            ->post(route('supervisor.machines.tutup-hari-kerja'), [
                'alat_id' => $machine->id,
                'tanggal' => now()->toDateString(),
                'liter_bbm' => 25.5,
                'harga_per_liter' => 12000,
                'jumlah_karung' => 42,
            ])
            ->assertSessionHasErrors(['lintang', 'bujur']);

        $this->assertDatabaseCount('tutup_hari_kerja', 0);
    }

    public function test_daily_closing_updates_machine_location_only_from_newest_record(): void
    {
        $supervisor = User::factory()->create(['peran' => User::ROLE_SUPERVISOR, 'aktif' => true]);
        $machine = Machine::factory()->create([
            'status' => Machine::STATUS_AVAILABLE,
            'lintang_pangkalan' => '-3.70000000',
            'bujur_pangkalan' => '114.70000000',
        ]);

        $payload = fn (string $date, string $lintang, string $bujur): array => [
            'alat_id' => $machine->id,
            'tanggal' => $date,
            'liter_bbm' => 20,
            'harga_per_liter' => 12000,
            'lintang' => $lintang,
            'bujur' => $bujur,
            'jumlah_karung' => 10,
        ];

        $this->actingAs($supervisor)
            ->post(route('supervisor.machines.tutup-hari-kerja'), $payload(now()->subDays(2)->toDateString(), '-3.1111111', '114.1111111'))
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->assertSame('-3.11111110', $machine->refresh()->lintang_pangkalan);
        $this->assertSame('114.11111110', $machine->bujur_pangkalan);

        $this->actingAs($supervisor)
            ->post(route('supervisor.machines.tutup-hari-kerja'), $payload(now()->subDay()->toDateString(), '-3.2222222', '114.2222222'))
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->assertSame('-3.22222220', $machine->refresh()->lintang_pangkalan);
        $this->assertSame('114.22222220', $machine->bujur_pangkalan);

        $this->actingAs($supervisor)
            ->post(route('supervisor.machines.tutup-hari-kerja'), $payload(now()->subDays(3)->toDateString(), '-3.9999999', '114.9999999'))
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->assertSame('-3.22222220', $machine->refresh()->lintang_pangkalan);
        $this->assertSame('114.22222220', $machine->bujur_pangkalan);
        $this->assertDatabaseHas('tutup_hari_kerja', [
            'alat_id' => $machine->id,
            'tanggal' => now()->subDays(3)->toDateString(),
            'lintang' => -3.9999999,
            'bujur' => 114.9999999,
        ]);
    }
}
