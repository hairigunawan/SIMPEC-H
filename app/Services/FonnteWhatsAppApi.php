<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class FonnteWhatsAppApi
{
    public function sendPasswordReset(string $phoneNumber, string $otp, string $resetUrl): void
    {
        $token = config('services.fonnte.token');

        if (! is_string($token) || $token === '') {
            throw new RuntimeException('Fonnte API token is not configured.');
        }

        $response = Http::acceptJson()
            ->asForm()
            ->withHeaders(['Authorization' => $token])
            ->timeout(10)
            ->post('https://api.fonnte.com/send', [
                'target' => $phoneNumber,
                'message' => "Permintaan ubah password SIMPEC-H.\nKode OTP Anda: {$otp}\nTautan ubah password (berlaku 10 menit): {$resetUrl}\nMasukkan OTP pada halaman tersebut. Jangan bagikan kode atau tautan ini kepada siapa pun.",
                'countryCode' => '0',
            ]);

        if (! $response->successful()) {
            $reason = $response->json('reason');
            $message = is_string($reason) && $reason !== ''
                ? "Fonnte API returned HTTP {$response->status()}: {$reason}"
                : "Fonnte API returned HTTP {$response->status()}.";

            throw new RuntimeException($message);
        }

        if ($response->json('status') !== true && $response->json('Status') !== true) {
            $reason = $response->json('reason');
            $message = is_string($reason) && $reason !== ''
                ? "Fonnte API did not accept the password reset message: {$reason}"
                : 'Fonnte API did not accept the password reset message.';

            throw new RuntimeException($message);
        }
    }

    public function sendRegistrationOtp(string $phoneNumber, string $otp): void
    {
        $token = config('services.fonnte.token');

        if (! is_string($token) || $token === '') {
            throw new RuntimeException('Fonnte API token is not configured.');
        }

        $response = Http::acceptJson()
            ->asForm()
            ->withHeaders(['Authorization' => $token])
            ->timeout(10)
            ->post('https://api.fonnte.com/send', [
                'target' => $phoneNumber,
                'message' => "Kode verifikasi SIMPEC-H Anda adalah {$otp}. Kode berlaku 5 menit. Jangan bagikan kode ini kepada siapa pun.",
                'countryCode' => '0',
            ]);

        if (! $response->successful()) {
            $reason = $response->json('reason');
            $message = is_string($reason) && $reason !== ''
                ? "Fonnte API returned HTTP {$response->status()}: {$reason}"
                : "Fonnte API returned HTTP {$response->status()}.";

            throw new RuntimeException($message);
        }

        if ($response->json('status') !== true && $response->json('Status') !== true) {
            $reason = $response->json('reason');
            $message = is_string($reason) && $reason !== ''
                ? 'Fonnte API did not accept the OTP message: '.$reason
                : 'Fonnte API did not accept the OTP message.';

            throw new RuntimeException($message);
        }
    }

    public function sendMessage(string $phoneNumber, string $message): void
    {
        $token = config('services.fonnte.token');

        if (! is_string($token) || $token === '') {
            throw new RuntimeException('Fonnte API token is not configured.');
        }

        $response = Http::acceptJson()
            ->asForm()
            ->withHeaders(['Authorization' => $token])
            ->timeout(10)
            ->post('https://api.fonnte.com/send', [
                'target' => $phoneNumber,
                'message' => $message,
                'countryCode' => '0',
            ]);

        if (! $response->successful()) {
            $reason = $response->json('reason');
            $message = is_string($reason) && $reason !== ''
                ? "Fonnte API returned HTTP {$response->status()}: {$reason}"
                : "Fonnte API returned HTTP {$response->status()}.";

            throw new RuntimeException($message);
        }

        if ($response->json('status') !== true && $response->json('Status') !== true) {
            $reason = $response->json('reason');
            $message = is_string($reason) && $reason !== ''
                ? 'Fonnte API did not accept the message: '.$reason
                : 'Fonnte API did not accept the message.';

            throw new RuntimeException($message);
        }
    }
}
