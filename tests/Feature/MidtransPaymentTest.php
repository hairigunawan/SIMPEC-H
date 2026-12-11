<?php

namespace Tests\Feature;

use App\Models\Rental;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class MidtransPaymentTest extends TestCase
{
    use LazilyRefreshDatabase;

    private const SERVER_KEY = 'SB-Mid-server-test-key';

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.midtrans.server_key' => self::SERVER_KEY,
            'services.midtrans.client_key' => 'SB-Mid-client-test-key',
            'services.midtrans.is_production' => false,
        ]);
    }

    public function test_farmer_initiates_snap_payment_for_own_unpaid_rental(): void
    {
        Http::fake([
            'app.sandbox.midtrans.com/*' => Http::response([
                'token' => 'snap-token-123',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v4/redirection/snap-token-123',
            ], 201),
        ]);

        $rental = Rental::factory()->create();
        $farmer = $rental->farmer;

        $response = $this->actingAs($farmer)->post(route('farmer.payments.pay', $rental));

        $response->assertRedirect('https://app.sandbox.midtrans.com/snap/v4/redirection/snap-token-123');

        Http::assertSent(function (ClientRequest $request) use ($rental): bool {
            return $request->url() === 'https://app.sandbox.midtrans.com/snap/v1/transactions'
                && $request['transaction_details']['gross_amount'] === (int) $rental->total_amount
                && str_starts_with($request['transaction_details']['order_id'], 'SIMPEC-R'.$rental->id.'-');
        });

        $rental->refresh();
        $this->assertStringStartsWith('SIMPEC-R'.$rental->id.'-', $rental->midtrans_order_id);
        $this->assertSame('pending', $rental->midtrans_status);
        $this->assertSame('snap-token-123', $rental->snap_token);
        $this->assertNotNull($rental->payment_expires_at);
        $this->assertSame(Rental::PAYMENT_UNPAID, $rental->payment_status);
    }

    public function test_farmer_cannot_pay_another_farmers_rental(): void
    {
        Http::fake();

        $rental = Rental::factory()->create();
        $otherFarmer = User::factory()->create(['role' => User::ROLE_FARMER]);

        $this->actingAs($otherFarmer)
            ->post(route('farmer.payments.pay', $rental))
            ->assertForbidden();

        Http::assertNothingSent();
        $this->assertNull($rental->refresh()->midtrans_order_id);
    }

    public function test_paid_rental_cannot_be_paid_again(): void
    {
        Http::fake();

        $rental = Rental::factory()->create(['payment_status' => Rental::PAYMENT_PAID]);

        $this->actingAs($rental->farmer)
            ->post(route('farmer.payments.pay', $rental))
            ->assertRedirect(route('dashboard'));

        Http::assertNothingSent();
    }

    public function test_payment_is_unavailable_when_midtrans_is_not_configured(): void
    {
        Http::fake();
        config(['services.midtrans.server_key' => '']);

        $rental = Rental::factory()->create();

        $this->actingAs($rental->farmer)
            ->post(route('farmer.payments.pay', $rental))
            ->assertRedirect(route('dashboard'))
            ->assertSessionHasErrors('payment');

        Http::assertNothingSent();
    }

    public function test_webhook_marks_rental_paid_on_valid_settlement(): void
    {
        $rental = $this->rentalWithOrder();

        $this->postJson(route('midtrans.webhook'), $this->webhookPayload($rental, 'settlement'))
            ->assertOk()
            ->assertJson(['status' => true]);

        $rental->refresh();
        $this->assertSame(Rental::PAYMENT_PAID, $rental->payment_status);
        $this->assertNotNull($rental->paid_at);
        $this->assertSame('settlement', $rental->midtrans_status);
        $this->assertSame('trx-'.$rental->id, $rental->midtrans_transaction_id);
        $this->assertSame('qris', $rental->midtrans_payment_type);
    }

    public function test_webhook_rejects_invalid_signature_without_changing_rental(): void
    {
        $rental = $this->rentalWithOrder();
        $payload = $this->webhookPayload($rental, 'settlement');
        $payload['signature_key'] = str_repeat('a', 128);

        $this->postJson(route('midtrans.webhook'), $payload)->assertForbidden();

        $rental->refresh();
        $this->assertSame(Rental::PAYMENT_UNPAID, $rental->payment_status);
        $this->assertNull($rental->paid_at);
    }

    public function test_webhook_rejects_amount_mismatch(): void
    {
        $rental = $this->rentalWithOrder();
        $payload = $this->webhookPayload($rental, 'settlement');
        $payload['gross_amount'] = '1.00';
        $payload['signature_key'] = $this->signature($payload['order_id'], $payload['status_code'], '1.00');

        $this->postJson(route('midtrans.webhook'), $payload)->assertStatus(422);

        $this->assertSame(Rental::PAYMENT_UNPAID, $rental->refresh()->payment_status);
    }

    public function test_webhook_is_idempotent_for_repeated_settlement_notifications(): void
    {
        $rental = $this->rentalWithOrder();

        $this->postJson(route('midtrans.webhook'), $this->webhookPayload($rental, 'settlement'))->assertOk();
        $firstPaidAt = $rental->refresh()->paid_at;

        $this->travel(30)->seconds();

        $this->postJson(route('midtrans.webhook'), $this->webhookPayload($rental, 'settlement'))->assertOk();

        $rental->refresh();
        $this->assertSame(Rental::PAYMENT_PAID, $rental->payment_status);
        $this->assertTrue($firstPaidAt->equalTo($rental->paid_at));
    }

    public function test_webhook_maps_expire_and_deny_statuses(): void
    {
        $expiredRental = $this->rentalWithOrder();
        $this->postJson(route('midtrans.webhook'), $this->webhookPayload($expiredRental, 'expire', '407'))
            ->assertOk();
        $this->assertSame(Rental::PAYMENT_EXPIRED, $expiredRental->refresh()->payment_status);

        $failedRental = $this->rentalWithOrder();
        $this->postJson(route('midtrans.webhook'), $this->webhookPayload($failedRental, 'deny', '200', 'deny'))
            ->assertOk();
        $this->assertSame(Rental::PAYMENT_FAILED, $failedRental->refresh()->payment_status);
    }

    public function test_paid_rental_is_not_overwritten_by_later_expire_notification(): void
    {
        $rental = $this->rentalWithOrder();

        $this->postJson(route('midtrans.webhook'), $this->webhookPayload($rental, 'settlement'))->assertOk();
        $this->postJson(route('midtrans.webhook'), $this->webhookPayload($rental, 'expire', '407'))->assertOk();

        $this->assertSame(Rental::PAYMENT_PAID, $rental->refresh()->payment_status);
    }

    public function test_webhook_ignores_unknown_order_gracefully(): void
    {
        $payload = $this->webhookPayloadForOrder('SIMPEC-R999999-20260101000000-abcd', 'settlement');

        $this->postJson(route('midtrans.webhook'), $payload)
            ->assertOk()
            ->assertJson(['status' => true]);
    }

    public function test_farmer_dashboard_lists_rentals_with_payment_button(): void
    {
        $rental = Rental::factory()->create();
        $farmer = $rental->farmer;

        $this->actingAs($farmer)
            ->get(route('dashboard.farmer'))
            ->assertOk()
            ->assertSee('Penyewaan Anda')
            ->assertSee('Bayar sekarang (Midtrans)');
    }

    private function rentalWithOrder(): Rental
    {
        $rental = Rental::factory()->create();
        $rental->update([
            'midtrans_order_id' => 'SIMPEC-R'.$rental->id.'-20260101000000-abcd',
        ]);

        return $rental->refresh();
    }

    /**
     * @return array<string, string|null>
     */
    private function webhookPayload(Rental $rental, string $status, string $statusCode = '200', ?string $fraud = 'accept'): array
    {
        $orderId = $rental->midtrans_order_id ?? 'SIMPEC-R'.$rental->id.'-20260101000000-abcd';
        $gross = number_format((float) $rental->total_amount, 2, '.', '');

        return [
            'order_id' => $orderId,
            'status_code' => $statusCode,
            'gross_amount' => $gross,
            'signature_key' => $this->signature($orderId, $statusCode, $gross),
            'transaction_status' => $status,
            'fraud_status' => $fraud,
            'transaction_id' => 'trx-'.$rental->id,
            'payment_type' => 'qris',
        ];
    }

    /**
     * @return array<string, string|null>
     */
    private function webhookPayloadForOrder(string $orderId, string $status): array
    {
        $gross = '500000.00';

        return [
            'order_id' => $orderId,
            'status_code' => '200',
            'gross_amount' => $gross,
            'signature_key' => $this->signature($orderId, '200', $gross),
            'transaction_status' => $status,
            'fraud_status' => 'accept',
            'transaction_id' => 'trx-unknown',
            'payment_type' => 'qris',
        ];
    }

    private function signature(string $orderId, string $statusCode, string $grossAmount): string
    {
        return hash('sha512', $orderId.$statusCode.$grossAmount.self::SERVER_KEY);
    }
}
