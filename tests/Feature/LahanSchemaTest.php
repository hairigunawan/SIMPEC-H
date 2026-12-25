<?php

namespace Tests\Feature;

use App\Models\Lahan;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class LahanSchemaTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_lahan_table_has_expected_columns(): void
    {
        $this->assertTrue(Schema::hasColumns('lahan', [
            'id',
            'petani_id',
            'nama_lahan',
            'alamat_patokan',
            'desa',
            'lintang',
            'bujur',
            'luas_hektar',
            'diarsipkan_pada',
            'created_at',
            'updated_at',
        ]));
    }

    public function test_lahan_belongs_to_farmer_and_is_accessible_from_farmer(): void
    {
        $farmer = User::factory()->create([
            'peran' => User::ROLE_FARMER,
            'desa' => 'Kramat',
        ]);

        $lahan = Lahan::factory()->create([
            'petani_id' => $farmer->id,
            'nama_lahan' => 'Sawah belakang masjid',
            'alamat_patokan' => 'RT 01 RW 02',
            'desa' => 'Kramat',
            'lintang' => '-3.7659500',
            'bujur' => '114.6955115',
            'luas_hektar' => '1.25',
            'diarsipkan_pada' => '2026-03-01 10:00:00',
        ]);

        $this->assertDatabaseHas('lahan', [
            'id' => $lahan->id,
            'petani_id' => $farmer->id,
            'nama_lahan' => 'Sawah belakang masjid',
            'alamat_patokan' => 'RT 01 RW 02',
            'desa' => 'Kramat',
        ]);
        $this->assertSame('-3.7659500', $lahan->lintang);
        $this->assertSame('114.6955115', $lahan->bujur);
        $this->assertSame('1.25', $lahan->luas_hektar);
        $this->assertInstanceOf(Carbon::class, $lahan->diarsipkan_pada);
        $this->assertTrue($lahan->petani->is($farmer));
        $this->assertTrue($farmer->lahans()->whereKey($lahan->id)->exists());
    }

    public function test_optional_lahan_fields_can_be_null(): void
    {
        $lahan = Lahan::factory()->create([
            'luas_hektar' => null,
            'diarsipkan_pada' => null,
        ]);

        $this->assertNull($lahan->luas_hektar);
        $this->assertNull($lahan->diarsipkan_pada);
    }
}
