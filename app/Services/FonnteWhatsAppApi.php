<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class FonnteWhatsAppApi
{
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

        $response->throw();

        if ($response->json('status') !== true && $response->json('Status') !== true) {
            throw new RuntimeException('Fonnte API did not accept the OTP message.');
        }
    }
}
