<?php

namespace Tests\Feature;

use App\Models\Pembayaran;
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

    public function test_farmer_initiates_snap_payment_for_own_verified_rental(): void
    {
        Http::fake([
            'app.sandbox.midtrans.com/*' => Http::response([
                'token' => 'snap-token-123',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v4/redirection/snap-token-123',
            ], 201),
        ]);

        $rental = Rental::factory()->create([
            'status_verifikasi' => Rental::STATUS_VERIFIKASI_KONFIRMASI_LANGSUNG,
        ]);
        $farmer = $rental->farmer;

        $response = $this->actingAs($farmer)->post(route('farmer.payments.pay', $rental));

        $response->assertRedirect('https://app.sandbox.midtrans.com/snap/v4/redirection/snap-token-123');

        Http::assertSent(function (ClientRequest $request) use ($rental): bool {
            return $request->url() === 'https://app.sandbox.midtrans.com/snap/v1/transactions'
                && $request['transaction_details']['gross_amount'] === (int) $rental->total_biaya;
        });

        $payment = Pembayaran::query()
            ->where('transaksi_penyewaan_id', $rental->id)
            ->where('metode', Pembayaran::METODE_QRIS)
            ->where('status', Pembayaran::STATUS_PENDING)
            ->first();

        $this->assertNotNull($payment);
        $this->assertNotNull($payment->midtrans_order_id);

        $this->assertSame(Rental::PAYMENT_UNPAID, $rental->refresh()->status_pembayaran);
    }

    public function test_farmer_cannot_pay_another_farmers_rental(): void
    {
        Http::fake();

        $rental = Rental::factory()->create([
            'status_verifikasi' => Rental::STATUS_VERIFIKASI_KONFIRMASI_LANGSUNG,
        ]);
        $otherFarmer = User::factory()->create(['peran' => User::ROLE_FARMER]);

        $this->actingAs($otherFarmer)
            ->post(route('farmer.payments.pay', $rental))
            ->assertForbidden();

        Http::assertNothingSent();
        $this->assertDatabaseCount('pembayaran', 0);
    }

    public function test_payment_blocked_until_karung_verified(): void
    {
        Http::fake();

        $rental = Rental::factory()->create();
        $farmer = $rental->farmer;

        $this->actingAs($farmer)
            ->post(route('farmer.payments.pay', $rental))
            ->assertStatus(409);

        Http::assertNothingSent();
        $this->assertDatabaseCount('pembayaran', 0);
    }

    public function test_paid_rental_cannot_be_paid_again(): void
    {
        Http::fake();

        $rental = Rental::factory()->create([
            'status_pembayaran' => Rental::PAYMENT_PAID,
            'status_verifikasi' => Rental::STATUS_VERIFIKASI_KONFIRMASI_LANGSUNG,
        ]);

        $this->actingAs($rental->farmer)
            ->post(route('farmer.payments.pay', $rental))
            ->assertRedirect(route('dashboard'));

        Http::assertNothingSent();
    }

    public function test_payment_is_unavailable_when_midtrans_is_not_configured(): void
    {
        Http::fake();
        config(['services.midtrans.server_key' => '']);

        $rental = Rental::factory()->create([
            'status_verifikasi' => Rental::STATUS_VERIFIKASI_KONFIRMASI_LANGSUNG,
        ]);

        $this->actingAs($rental->farmer)
            ->post(route('farmer.payments.pay', $rental))
            ->assertRedirect(route('dashboard'))
            ->assertSessionHasErrors('payment');

        Http::assertNothingSent();
    }

    public function test_webhook_marks_payment_paid_on_valid_settlement(): void
    {
        $payment = $this->paymentWithOrder();

        $this->postJson(route('midtrans.webhook'), $this->webhookPayload($payment, 'settlement'))
            ->assertOk()
            ->assertJson(['status' => true]);

        $payment->refresh();
        $this->assertSame(Pembayaran::STATUS_PAID, $payment->status);
        $this->assertNotNull($payment->dibayar_pada);
        $this->assertSame('settlement', $payment->midtrans_status);
        $this->assertSame('trx-'.$payment->id, $payment->midtrans_transaction_id);
        $this->assertSame('qris', $payment->midtrans_payment_type);

        $this->assertDatabaseHas('distribusi_dana', [
            'transaksi_penyewaan_id' => $payment->transaksi_penyewaan_id,
        ]);
    }

    public function test_webhook_rejects_invalid_signature_without_changing_payment(): void
    {
        $payment = $this->paymentWithOrder();
        $payload = $this->webhookPayload($payment, 'settlement');
        $payload['signature_key'] = str_repeat('a', 128);

        $this->postJson(route('midtrans.webhook'), $payload)->assertForbidden();

        $payment->refresh();
        $this->assertSame(Pembayaran::STATUS_PENDING, $payment->status);
        $this->assertNull($payment->dibayar_pada);
        $this->assertNull($payment->payload_webhook);
    }

    public function test_webhook_rejects_amount_mismatch(): void
    {
        $payment = $this->paymentWithOrder();
        $payload = $this->webhookPayload($payment, 'settlement');
        $payload['gross_amount'] = '1.00';
        $payload['signature_key'] = $this->signature($payload['order_id'], $payload['status_code'], '1.00');

        $this->postJson(route('midtrans.webhook'), $payload)->assertStatus(422);

        $this->assertSame(Pembayaran::STATUS_PENDING, $payment->refresh()->status);
    }

    public function test_webhook_is_idempotent_for_repeated_settlement_notifications(): void
    {
        $payment = $this->paymentWithOrder();

        $this->postJson(route('midtrans.webhook'), $this->webhookPayload($payment, 'settlement'))->assertOk();
        $firstPaidAt = $payment->refresh()->dibayar_pada;

        $this->travel(30)->seconds();

        $this->postJson(route('midtrans.webhook'), $this->webhookPayload($payment, 'settlement'))->assertOk();

        $payment->refresh();
        $this->assertSame(Pembayaran::STATUS_PAID, $payment->status);
        $this->assertTrue($firstPaidAt->equalTo($payment->dibayar_pada));
    }

    public function test_webhook_maps_expire_status(): void
    {
        $payment = $this->paymentWithOrder();
        $this->postJson(route('midtrans.webhook'), $this->webhookPayload($payment, 'expire', '407'))
            ->assertOk();

        $this->assertSame(Pembayaran::STATUS_EXPIRED, $payment->refresh()->status);
        $this->assertSame(Rental::PAYMENT_UNPAID, $payment->transaksi->refresh()->status_pembayaran);
    }

    public function test_expired_payment_can_be_retried_with_new_order(): void
    {
        Http::fake([
            'app.sandbox.midtrans.com/*' => Http::response([
                'token' => 'snap-token-retry',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v4/redirection/snap-token-retry',
            ], 201),
        ]);

        $payment = $this->paymentWithOrder();
        $oldOrderId = $payment->midtrans_order_id;

        $this->postJson(route('midtrans.webhook'), $this->webhookPayload($payment, 'expire', '407'))
            ->assertOk();
        $this->assertSame(Pembayaran::STATUS_EXPIRED, $payment->refresh()->status);

        $rental = $payment->transaksi->refresh();
        $this->actingAs($rental->farmer)
            ->post(route('farmer.payments.pay', $rental))
            ->assertRedirect('https://app.sandbox.midtrans.com/snap/v4/redirection/snap-token-retry');

        $this->assertDatabaseCount('pembayaran', 2);
        $newPayment = Pembayaran::query()
            ->where('transaksi_penyewaan_id', $rental->id)
            ->where('midtrans_order_id', '!=', $oldOrderId)
            ->first();
        $this->assertNotNull($newPayment);
        $this->assertSame(Pembayaran::STATUS_PENDING, $newPayment->status);

        $oldPayment = Pembayaran::query()->where('midtrans_order_id', $oldOrderId)->first();
        $this->assertSame(Pembayaran::STATUS_EXPIRED, $oldPayment->status);

        Http::assertSent(function (ClientRequest $request) use ($rental): bool {
            return str_starts_with($request['transaction_details']['order_id'], 'SIMPEC-R'.$rental->id.'-');
        });
    }

    public function test_webhook_ignores_unknown_order_gracefully(): void
    {
        $payload = $this->webhookPayloadForOrder('SIMPEC-R999999-20260101000000-abcd', 'settlement');

        $this->postJson(route('midtrans.webhook'), $payload)
            ->assertOk()
            ->assertJson(['status' => true]);
    }

    private function paymentWithOrder(): Pembayaran
    {
        $rental = Rental::factory()->create();
        $rental->status_verifikasi = Rental::STATUS_VERIFIKASI_KONFIRMASI_LANGSUNG;
        $rental->save();

        return Pembayaran::query()->create([
            'transaksi_penyewaan_id' => $rental->id,
            'metode' => Pembayaran::METODE_QRIS,
            'status' => Pembayaran::STATUS_PENDING,
            'jumlah' => (int) $rental->total_biaya,
            'midtrans_order_id' => 'SIMPEC-R'.$rental->id.'-20260101000000-abcd',
            'snap_token' => 'snap-token',
            'snap_redirect_url' => 'https://app.sandbox.midtrans.com/snap/v4/redirection/snap-token',
            'kedaluwarsa_pada' => now()->addDay(),
        ]);
    }

    /**
     * @return array<string, string|null>
     */
    private function webhookPayload(Pembayaran $payment, string $status, string $statusCode = '200', ?string $fraud = 'accept'): array
    {
        $rental = $payment->transaksi;
        $orderId = $payment->midtrans_order_id ?? 'SIMPEC-R'.$rental->id.'-20260101000000-abcd';
        $gross = number_format((float) $payment->jumlah, 2, '.', '');

        return [
            'order_id' => $orderId,
            'status_code' => $statusCode,
            'gross_amount' => $gross,
            'signature_key' => $this->signature($orderId, $statusCode, $gross),
            'transaction_status' => $status,
            'fraud_status' => $fraud,
            'transaction_id' => 'trx-'.$payment->id,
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
