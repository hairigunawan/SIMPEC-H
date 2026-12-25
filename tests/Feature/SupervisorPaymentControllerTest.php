<?php

namespace Tests\Feature;

use App\Models\Rental;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class SupervisorPaymentControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_supervisor_marks_unpaid_rental_paid_with_audit_details(): void
    {
        $this->travelTo('2026-03-05 10:00:00');
        $rental = Rental::factory()->create([
            'status_verifikasi' => Rental::STATUS_VERIFIKASI_KONFIRMASI_LANGSUNG,
        ]);
        $supervisor = $rental->supervisor;

        $response = $this->actingAs($supervisor)->patch(route('supervisor.payments.paid', $rental));

        $response->assertRedirect(route('supervisor.payments.index'));

        $rental->refresh();
        $this->assertSame(Rental::PAYMENT_PAID, $rental->status_pembayaran);
        $this->assertSame($supervisor->id, $rental->dibayar_oleh);
        $this->assertSame('2026-03-05 10:00:00', $rental->dibayar_pada->format('Y-m-d H:i:s'));
    }

    public function test_marking_paid_from_finance_preserves_active_tab(): void
    {
        $rental = Rental::factory()->create([
            'status_pembayaran' => Rental::PAYMENT_UNPAID,
            'status_verifikasi' => Rental::STATUS_VERIFIKASI_KONFIRMASI_LANGSUNG,
        ]);
        $supervisor = $rental->supervisor;

        $this->actingAs($supervisor)
            ->patch(route('supervisor.payments.paid', $rental), [
                'from' => 'finance',
                'tab' => 'pending',
            ])
            ->assertRedirect(route('supervisor.finance.index', ['tab' => 'pending']));

        $this->assertSame(Rental::PAYMENT_PAID, $rental->refresh()->status_pembayaran);
    }

    public function test_admin_cannot_mark_rental_paid(): void
    {
        $rental = Rental::factory()->create();
        $admin = User::factory()->create(['peran' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->patch(route('supervisor.payments.paid', $rental))
            ->assertForbidden();

        $this->assertSame(Rental::PAYMENT_UNPAID, $rental->refresh()->status_pembayaran);
        $this->assertNull($rental->dibayar_oleh);
        $this->assertNull($rental->dibayar_pada);
    }

    public function test_guest_is_sent_to_supervisor_login_for_payment_verification(): void
    {
        $this->get(route('supervisor.payments.index'))
            ->assertRedirect(route('supervisor.login'));
    }
}
