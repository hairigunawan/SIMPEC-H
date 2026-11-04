<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use RuntimeException;

class FonnteWebhookController extends Controller
{
    public function receive(Request $request, string $secret): JsonResponse
    {
        $webhookSecret = config('services.fonnte.webhook_secret');

        if (! is_string($webhookSecret) || $webhookSecret === '') {
            throw new RuntimeException('Fonnte webhook secret is not configured.');
        }

        if (! hash_equals($webhookSecret, $secret)) {
            return response()->json(['status' => false], 403);
        }

        $request->validate([
            'sender' => ['required', 'string', 'max:30'],
            'message' => ['required', 'string', 'max:60000'],
        ]);

        return response()->json(['status' => true]);
    }
}
