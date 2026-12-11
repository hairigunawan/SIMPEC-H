<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Machine;
use App\Models\Rental;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AdminActivityLogTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_creating_an_account_records_an_activity(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)->post(route('admin.accounts.store'), [
            'nama_lengkap' => 'Petani Log',
            'role' => User::ROLE_FARMER,
            'email' => null,
            'no_hp' => '6281234500011',
            'nik' => '1234567890123411',
            'desa' => 'Penjaratan',
            'password' => 'farmer-log-password',
        ])->assertRedirect(route('admin.accounts.index', ['group' => 'farmers']));

        $log = ActivityLog::query()->sole();

        $this->assertSame($admin->id, $log->user_id);
        $this->assertSame(ActivityLog::ACTION_CREATED, $log->action);
        $this->assertSame(User::class, $log->subject_type);
        $this->assertSame('Petani Log', $log->subject_label);
        $this->assertSame('Menambah akun', $log->description);
        $this->assertNull($log->changes);
    }

    public function test_updating_an_account_records_changes_but_not_the_password(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $operator = User::factory()->create([
            'role' => User::ROLE_OPERATOR,
            'nama_lengkap' => 'Operator Lama',
        ]);

        $this->actingAs($admin)->put(route('admin.accounts.update', $operator), [
            'nama_lengkap' => 'Operator Baru',
            'role' => User::ROLE_OPERATOR,
            'email' => $operator->email,
            'no_hp' => $operator->no_hp,
            'password' => 'operator-baru-password',
        ])->assertRedirect(route('admin.accounts.index', ['group' => 'staff']));

        $log = ActivityLog::query()
            ->where('action', ActivityLog::ACTION_UPDATED)
            ->where('subject_id', $operator->id)
            ->sole();

        $this->assertSame('Operator Baru', $log->changes['nama_lengkap']);
        $this->assertArrayNotHasKey('password', $log->changes);
        $this->assertArrayNotHasKey('remember_token', $log->changes);
    }

    public function test_deleting_a_machine_records_an_activity(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $machine = Machine::factory()->create(['unit_code' => 'CH-999', 'name' => 'Mesin Uji']);

        $this->actingAs($admin);

        $machine->delete();

        $log = ActivityLog::query()
            ->where('action', ActivityLog::ACTION_DELETED)
            ->sole();

        $this->assertSame(Machine::class, $log->subject_type);
        $this->assertSame('CH-999 Mesin Uji', $log->subject_label);
        $this->assertSame('Menghapus alat', $log->description);
    }

    public function test_verifying_a_payment_is_described_as_payment_verification(): void
    {
        $supervisor = User::factory()->create(['role' => User::ROLE_SUPERVISOR]);
        $rental = Rental::factory()->create(['payment_status' => Rental::PAYMENT_UNPAID]);

        $this->actingAs($supervisor);

        $rental->update(['payment_status' => Rental::PAYMENT_PAID]);

        $log = ActivityLog::query()
            ->where('subject_type', Rental::class)
            ->where('subject_id', $rental->id)
            ->sole();

        $this->assertSame('Memverifikasi pembayaran penyewaan', $log->description);
    }

    public function test_activity_is_not_logged_without_an_authenticated_user(): void
    {
        User::factory()->create();

        $this->assertDatabaseCount('activity_logs', 0);
    }

    public function test_farmer_cannot_view_activity_logs(): void
    {
        $farmer = User::factory()->create(['role' => User::ROLE_FARMER]);

        $this->actingAs($farmer)
            ->get(route('admin.activity-logs.index'))
            ->assertForbidden();
    }

    public function test_guest_is_redirected_to_admin_login_for_activity_logs(): void
    {
        $this->get(route('admin.activity-logs.index'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_view_and_filter_activity_logs(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        ActivityLog::factory()->create([
            'user_id' => $admin->id,
            'action' => ActivityLog::ACTION_CREATED,
            'subject_label' => 'Petani Tampil',
            'description' => 'Menambah akun',
        ]);
        ActivityLog::factory()->create([
            'user_id' => $admin->id,
            'action' => ActivityLog::ACTION_UPDATED,
            'subject_label' => 'Penjaratan',
            'description' => 'Memperbarui tarif',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.activity-logs.index'))
            ->assertOk()
            ->assertSee('Log aktivitas')
            ->assertSee('Menambah akun')
            ->assertSee('Memperbarui tarif');

        $this->get(route('admin.activity-logs.index', ['action' => ActivityLog::ACTION_CREATED]))
            ->assertOk()
            ->assertSee('Menambah akun')
            ->assertDontSee('Memperbarui tarif');

        $this->get(route('admin.activity-logs.index', ['search' => 'Penjaratan']))
            ->assertOk()
            ->assertSee('Memperbarui tarif')
            ->assertDontSee('Menambah akun');
    }
}
