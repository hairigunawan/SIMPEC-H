<?php

namespace Tests\Feature;

use App\Models\HarvestRequest;
use App\Models\Lahan;
use App\Models\Machine;
use App\Models\Rental;
use App\Models\User;
use App\Models\VillageTariff;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class SupervisorWorkspaceControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_supervisor_can_open_workspace_pages(): void
    {
        $supervisor = User::factory()->create(['peran' => User::ROLE_SUPERVISOR]);

        $this->actingAs($supervisor)
            ->get(route('supervisor.dashboard'))
            ->assertOk();

        $this->get(route('supervisor.harvests.index'))->assertOk();
        $this->get(route('supervisor.harvests.schedule'))->assertOk();
        $this->get(route('supervisor.finance.index'))->assertOk();
        $this->get(route('supervisor.machines.index'))->assertOk();
        $this->get(route('supervisor.staff.index'))->assertOk();
    }

    public function test_supervisor_dashboard_shows_financial_summary_and_empty_payout_state(): void
    {
        $supervisor = User::factory()->create(['peran' => User::ROLE_SUPERVISOR]);
        $farmer = User::factory()->create([
            'peran' => User::ROLE_FARMER,
            'no_hp' => null,
            'aktif' => true,
        ]);
        $tariff = VillageTariff::factory()->create([
            'desa' => 'Panjaratan',
            'harga_per_karung' => 35000,
            'bagian_pengawas' => 2000,
            'bagian_operator' => 5000,
            'bagian_pembantu' => 4000,
        ]);

        Rental::factory()->create([
            'petani_id' => $farmer->id,
            'tarif_desa_id' => $tariff->id,
            'pengawas_id' => $supervisor->id,
            'desa' => 'Panjaratan',
            'tanggal_panen' => now()->toDateString(),
            'jumlah_karung' => 42,
            'harga_per_karung' => 35000,
            'total_biaya' => 1470000,
            'status_pembayaran' => Rental::PAYMENT_PAID,
            'dibayar_pada' => now(),
        ]);

        Rental::factory()->create([
            'petani_id' => $farmer->id,
            'tarif_desa_id' => $tariff->id,
            'pengawas_id' => $supervisor->id,
            'desa' => 'Panjaratan',
            'tanggal_panen' => now()->subDays(40)->toDateString(),
            'jumlah_karung' => 38,
            'harga_per_karung' => 35000,
            'total_biaya' => 1330000,
            'status_pembayaran' => Rental::PAYMENT_UNPAID,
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

    public function test_dashboard_search_matches_village_and_offers_complete_dialog(): void
    {
        $supervisor = User::factory()->create(['peran' => User::ROLE_SUPERVISOR, 'aktif' => true]);
        $matchingFarmer = User::factory()->create(['peran' => User::ROLE_FARMER, 'nama_lengkap' => 'Petani Pencocokan', 'aktif' => true]);
        $otherFarmer = User::factory()->create(['peran' => User::ROLE_FARMER, 'nama_lengkap' => 'Petani Lainnya', 'aktif' => true]);

        Rental::factory()->create([
            'petani_id' => $matchingFarmer->id,
            'pengawas_id' => $supervisor->id,
            'desa' => 'Panjaratan',
            'status_pembayaran' => Rental::PAYMENT_UNPAID,
        ]);
        Rental::factory()->create([
            'petani_id' => $otherFarmer->id,
            'pengawas_id' => $supervisor->id,
            'desa' => 'Kramat',
            'status_pembayaran' => Rental::PAYMENT_UNPAID,
        ]);
        HarvestRequest::factory()->create([
            'petani_id' => $matchingFarmer->id,
            'desa' => 'Panjaratan',
            'status' => HarvestRequest::STATUS_SCHEDULED,
            'pengawas_id' => $supervisor->id,
            'dijadwalkan_pada' => now()->subDay(),
        ]);

        $this->actingAs($supervisor)
            ->get(route('supervisor.dashboard', ['search' => 'Panjaratan']))
            ->assertOk()
            ->assertSee('Petani Pencocokan')
            ->assertDontSee('Petani Lainnya')
            ->assertSee('complete-harvest-dialog')
            ->assertSee('Catat Hasil Panen');
    }

    public function test_farmer_can_submit_harvest_request(): void
    {
        $farmer = User::factory()->create([
            'peran' => User::ROLE_FARMER,
            'desa' => 'Panjaratan',
            'aktif' => true,
        ]);
        $lahan = Lahan::factory()->create([
            'petani_id' => $farmer->id,
            'desa' => 'Panjaratan',
            'diarsipkan_pada' => null,
        ]);

        $this->actingAs($farmer)
            ->post(route('farmer.harvests.store'), [
                'lahan_id' => $lahan->id,
                'tanggal_diinginkan' => now()->addDays(3)->toDateString(),
                'perkiraan_kg' => 1500,
                'perkiraan_jumlah_karung' => 25,
                'catatan' => 'Lahan dekat jalan desa',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('pengajuan_penyewaan', [
            'petani_id' => $farmer->id,
            'lahan_id' => $lahan->id,
            'desa' => 'Panjaratan',
            'status' => HarvestRequest::STATUS_PENDING,
            'perkiraan_jumlah_karung' => 25,
            'perkiraan_kg' => 1500,
        ]);
    }

    public function test_supervisor_approves_request_and_creates_schedule(): void
    {
        $supervisor = User::factory()->create(['peran' => User::ROLE_SUPERVISOR, 'aktif' => true]);
        $farmer = User::factory()->create(['peran' => User::ROLE_FARMER, 'desa' => 'Panjaratan']);
        $operator = User::factory()->create(['peran' => User::ROLE_OPERATOR, 'aktif' => true]);
        $helper = User::factory()->create(['peran' => User::ROLE_HELPER, 'aktif' => true]);
        $machine = Machine::factory()->create(['status' => Machine::STATUS_AVAILABLE]);
        $request = HarvestRequest::query()->create([
            'petani_id' => $farmer->id,
            'desa' => 'Panjaratan',
            'tanggal_diinginkan' => now()->addDays(2)->toDateString(),
            'perkiraan_jumlah_karung' => 20,
            'status' => HarvestRequest::STATUS_PENDING,
        ]);

        $this->actingAs($supervisor)
            ->patch(route('supervisor.harvests.approve', $request), [
                'operator_id' => $operator->id,
                'pembantu_id' => $helper->id,
                'alat_id' => $machine->id,
                'dijadwalkan_pada' => now()->addDays(2)->format('Y-m-d H:i:s'),
                'catatan_keputusan' => 'Disepakati petani',
            ])
            ->assertRedirect();

        $this->assertSame(HarvestRequest::STATUS_SCHEDULED, $request->refresh()->status);
        $this->assertSame($supervisor->id, $request->pengawas_id);
        $this->assertSame($machine->id, $request->alat_id);
    }

    public function test_supervisor_creates_and_updates_calendar_schedule(): void
    {
        $supervisor = User::factory()->create(['peran' => User::ROLE_SUPERVISOR, 'aktif' => true]);
        $farmer = User::factory()->create(['peran' => User::ROLE_FARMER, 'desa' => 'Panjaratan', 'aktif' => true]);
        $operator = User::factory()->create(['peran' => User::ROLE_OPERATOR, 'aktif' => true]);
        $helper = User::factory()->create(['peran' => User::ROLE_HELPER, 'aktif' => true]);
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
            'petani_id' => $farmer->id,
            'operator_id' => $operator->id,
            'pembantu_id' => $helper->id,
            'alat_id' => $machine->id,
            'dijadwalkan_pada' => now()->addDays(2)->format('Y-m-d H:i:s'),
            'catatan_keputusan' => 'Disepakati melalui kalender',
        ])
            ->assertRedirect(route('supervisor.harvests.schedule'));

        $schedule = HarvestRequest::query()->where('petani_id', $farmer->id)->firstOrFail();

        $this->actingAs($supervisor)
            ->patch(route('supervisor.harvests.schedule.update', $schedule), [
                'operator_id' => $operator->id,
                'pembantu_id' => $helper->id,
                'alat_id' => $machine->id,
                'dijadwalkan_pada' => now()->addDays(3)->format('Y-m-d H:i:s'),
            ])
            ->assertRedirect();

        $this->assertSame(HarvestRequest::STATUS_SCHEDULED, $schedule->refresh()->status);
        $this->assertSame($operator->id, $schedule->operator_id);
        $this->assertSame($helper->id, $schedule->pembantu_id);
        $this->assertSame($machine->id, $schedule->alat_id);
    }

    public function test_supervisor_records_daily_closing_and_machine_status(): void
    {
        $supervisor = User::factory()->create(['peran' => User::ROLE_SUPERVISOR, 'aktif' => true]);
        $machine = Machine::factory()->create(['status' => Machine::STATUS_AVAILABLE]);

        $this->actingAs($supervisor)
            ->post(route('supervisor.machines.tutup-hari-kerja'), [
                'alat_id' => $machine->id,
                'tanggal' => now()->toDateString(),
                'liter_bbm' => 25,
                'harga_per_liter' => 12000,
                'lintang' => '-3.7659500',
                'bujur' => '114.6955115',
                'jumlah_karung' => 25,
            ])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->actingAs($supervisor)
            ->patch(route('supervisor.machines.status', $machine), [
                'status' => Machine::STATUS_MAINTENANCE,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('tutup_hari_kerja', [
            'alat_id' => $machine->id,
            'dicatat_oleh' => $supervisor->id,
            'liter_bbm' => 25,
            'harga_per_liter' => 12000,
            'total_biaya' => 300000,
            'jumlah_karung' => 25,
        ]);
        $this->assertSame(Machine::STATUS_MAINTENANCE, $machine->refresh()->status);

        $this->actingAs($supervisor)
            ->get(route('supervisor.machines.index'))
            ->assertOk()
            ->assertSee('closing-create-dialog', false)
            ->assertSee('machine-detail-'.$machine->id, false)
            ->assertSee('Riwayat tutup hari kerja '.$machine->kode_unit)
            ->assertSee('25,00 L')
            ->assertSee('Rp 300.000');
    }

    public function test_admin_cannot_open_supervisor_workspace(): void
    {
        $admin = User::factory()->create(['peran' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->get(route('supervisor.dashboard'))
            ->assertForbidden();
    }

    public function test_supervisor_finance_only_contains_assigned_rentals(): void
    {
        $supervisor = User::factory()->create(['peran' => User::ROLE_SUPERVISOR, 'aktif' => true]);
        $otherSupervisor = User::factory()->create(['peran' => User::ROLE_SUPERVISOR, 'aktif' => true]);
        $tariff = VillageTariff::factory()->create();
        Rental::factory()->create([
            'pengawas_id' => $supervisor->id,
            'tarif_desa_id' => $tariff->id,
            'petani_id' => User::factory()->create(['peran' => User::ROLE_FARMER])->id,
            'status_pembayaran' => Rental::PAYMENT_UNPAID,
            'total_biaya' => 111111,
        ]);
        Rental::factory()->create([
            'pengawas_id' => $otherSupervisor->id,
            'tarif_desa_id' => $tariff->id,
            'petani_id' => User::factory()->create(['peran' => User::ROLE_FARMER])->id,
            'status_pembayaran' => Rental::PAYMENT_UNPAID,
            'total_biaya' => 999999,
        ]);

        $this->actingAs($supervisor)
            ->get(route('supervisor.finance.index'))
            ->assertOk()
            ->assertSee('Rp 111.111')
            ->assertDontSee('Rp 999.999');
    }
}
