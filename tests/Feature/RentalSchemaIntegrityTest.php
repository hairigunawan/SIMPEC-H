<?php

namespace Tests\Feature;

use App\Models\HarvestRequest;
use App\Models\Machine;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class RentalSchemaIntegrityTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_rental_table_stores_bag_count_only_and_keeps_separate_status_columns(): void
    {
        $this->assertTrue(Schema::hasColumns('transaksi_penyewaan', [
            'jumlah_karung',
            'status_pembayaran',
            'status',
            'midtrans_status',
        ]));
        $this->assertFalse(Schema::hasColumn('transaksi_penyewaan', 'berat_panen_kg'));
    }

    public function test_land_and_daily_closing_coordinates_use_consistent_names(): void
    {
        $this->assertTrue(Schema::hasColumns('lahan', ['lintang', 'bujur']));
        $this->assertFalse(Schema::hasColumn('lahan', 'latitude'));
        $this->assertFalse(Schema::hasColumn('lahan', 'longitude'));

        $this->assertTrue(Schema::hasColumns('tutup_hari_kerja', ['lintang', 'bujur']));
        $this->assertFalse(Schema::hasColumn('tutup_hari_kerja', 'latitude'));
        $this->assertFalse(Schema::hasColumn('tutup_hari_kerja', 'longitude'));

        $columns = collect(Schema::getColumns('tutup_hari_kerja'))->keyBy('name');

        $this->assertFalse($columns['lintang']['nullable']);
        $this->assertFalse($columns['bujur']['nullable']);
    }

    public function test_schedule_assignments_cannot_be_removed_while_referenced(): void
    {
        $supervisor = User::factory()->create(['peran' => User::ROLE_SUPERVISOR, 'aktif' => true]);
        $operator = User::factory()->create(['peran' => User::ROLE_OPERATOR, 'aktif' => true]);
        $helper = User::factory()->create(['peran' => User::ROLE_HELPER, 'aktif' => true]);
        $machine = Machine::factory()->create(['status' => Machine::STATUS_AVAILABLE]);

        $harvestRequest = HarvestRequest::factory()->create([
            'status' => HarvestRequest::STATUS_SCHEDULED,
            'pengawas_id' => $supervisor->id,
            'operator_id' => $operator->id,
            'pembantu_id' => $helper->id,
            'alat_id' => $machine->id,
        ]);

        foreach ([$supervisor, $operator, $helper, $machine] as $assigned) {
            $blocked = false;

            try {
                $assigned->delete();
            } catch (QueryException) {
                $blocked = true;
            }

            $this->assertTrue($blocked, 'Data yang masih ditugaskan pada jadwal tidak boleh dihapus.');
            $this->assertDatabaseHas($assigned->getTable(), ['id' => $assigned->id]);
        }

        $this->assertDatabaseHas('pengajuan_penyewaan', [
            'id' => $harvestRequest->id,
            'pengawas_id' => $supervisor->id,
            'operator_id' => $operator->id,
            'pembantu_id' => $helper->id,
            'alat_id' => $machine->id,
        ]);
    }
}
