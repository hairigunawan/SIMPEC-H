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
        $rental = Rental::factory()->create();
        $supervisor = $rental->supervisor;

        $response = $this->actingAs($supervisor)->patch(route('supervisor.payments.paid', $rental));

        $response->assertRedirect(route('supervisor.payments.index'));

        $rental->refresh();
        $this->assertSame(Rental::PAYMENT_PAID, $rental->payment_status);
        $this->assertSame($supervisor->id, $rental->paid_by);
        $this->assertSame('2026-03-05 10:00:00', $rental->paid_at->format('Y-m-d H:i:s'));
    }

    public function test_admin_cannot_mark_rental_paid(): void
    {
        $rental = Rental::factory()->create();
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->patch(route('supervisor.payments.paid', $rental))
            ->assertForbidden();

        $this->assertSame(Rental::PAYMENT_UNPAID, $rental->refresh()->payment_status);
        $this->assertNull($rental->paid_by);
        $this->assertNull($rental->paid_at);
    }

    public function test_guest_is_sent_to_supervisor_login_for_payment_verification(): void
    {
        $this->get(route('supervisor.payments.index'))
            ->assertRedirect(route('supervisor.login'));
    }
}
