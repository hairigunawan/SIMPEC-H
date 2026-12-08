<?php

namespace App\Services;

use App\Models\Rental;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class MidtransSnap
{
    private const SANDBOX_SNAP_URL = 'https://app.sandbox.midtrans.com/snap/v1/transactions';

    private const PRODUCTION_SNAP_URL = 'https://app.midtrans.com/snap/v1/transactions';

    /**
     * @return array{token: string, redirect_url: string}
     */
    public function createTransaction(Rental $rental, string $orderId): array
    {
        $response = Http::acceptJson()
            ->withBasicAuth($this->serverKey(), '')
            ->timeout(15)
            ->post($this->snapUrl(), [
                'transaction_details' => [
                    'order_id' => $orderId,
                    'gross_amount' => (int) $rental->total_amount,
                ],
                'item_details' => [[
                    'id' => 'rental-'.$rental->id,
                    'price' => (int) $rental->total_amount,
                    'quantity' => 1,
                    'name' => 'Sewa alat panen - '.$rental->village,
                ]],
                'customer_details' => [
                    'first_name' => $rental->farmer->nama_lengkap,
                    'phone' => $rental->farmer->no_hp,
                ],
                'expiry' => [
                    'unit' => 'hours',
                    'duration' => 24,
                ],
            ]);

        if (! $response->successful()) {
            $errors = $response->json('error_messages');
            $reason = is_array($errors)
                ? implode(' ', array_filter($errors, 'is_string'))
                : (is_string($errors) ? $errors : '');

            throw new RuntimeException(
                $reason !== ''
                    ? "Midtrans Snap returned HTTP {$response->status()}: {$reason}"
                    : "Midtrans Snap returned HTTP {$response->status()}."
            );
        }

        $token = $response->json('token');
        $redirectUrl = $response->json('redirect_url');

        if (! is_string($token) || $token === '' || ! is_string($redirectUrl) || $redirectUrl === '') {
            throw new RuntimeException('Midtrans Snap response did not include a token and redirect URL.');
        }

        return ['token' => $token, 'redirect_url' => $redirectUrl];
    }

    public function isConfigured(): bool
    {
        return $this->serverKeyOrNull() !== null;
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function hasValidSignature(array $payload): bool
    {
        $serverKey = $this->serverKeyOrNull();
        $orderId = $payload['order_id'] ?? null;
        $statusCode = $payload['status_code'] ?? null;
        $grossAmount = $payload['gross_amount'] ?? null;
        $signature = $payload['signature_key'] ?? null;

        if (
            $serverKey === null
            || ! is_string($orderId)
            || ! is_string($statusCode)
            || ! is_string($grossAmount)
            || ! is_string($signature)
        ) {
            return false;
        }

        $expected = hash('sha512', $orderId.$statusCode.$grossAmount.$serverKey);

        return hash_equals($expected, $signature);
    }

    public function mapPaymentStatus(string $transactionStatus, ?string $fraudStatus = null): ?string
    {
        return match ($transactionStatus) {
            'capture' => match ($fraudStatus) {
                'challenge' => null,
                'deny' => Rental::PAYMENT_FAILED,
                default => Rental::PAYMENT_PAID,
            },
            'settlement' => Rental::PAYMENT_PAID,
            'deny', 'cancel', 'failure' => Rental::PAYMENT_FAILED,
            'expire' => Rental::PAYMENT_EXPIRED,
            default => null,
        };
    }

    public function orderIdFor(Rental $rental): string
    {
        return sprintf('SIMPEC-R%d-%s-%s', $rental->id, now()->format('YmdHis'), Str::lower(Str::random(6)));
    }

    public function rentalIdFromOrderId(string $orderId): ?int
    {
        if (preg_match('/^SIMPEC-R(\d+)-/', $orderId, $matches) !== 1) {
            return null;
        }

        return (int) $matches[1];
    }

    private function snapUrl(): string
    {
        return config('services.midtrans.is_production')
            ? self::PRODUCTION_SNAP_URL
            : self::SANDBOX_SNAP_URL;
    }

    private function serverKey(): string
    {
        $key = $this->serverKeyOrNull();

        if ($key === null) {
            throw new RuntimeException('Midtrans server key is not configured.');
        }

        return $key;
    }

    private function serverKeyOrNull(): ?string
    {
        $key = config('services.midtrans.server_key');

        return is_string($key) && $key !== '' ? $key : null;
    }
}
