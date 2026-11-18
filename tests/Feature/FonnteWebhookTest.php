<?php

namespace Tests\Feature;

use Tests\TestCase;

class FonnteWebhookTest extends TestCase
{
    public function test_fonnte_can_deliver_a_valid_incoming_message(): void
    {
        config(['services.fonnte.webhook_secret' => 'test-webhook-secret']);

        $this->postJson(route('fonnte.webhook.receive', ['secret' => 'test-webhook-secret']), [
            'sender' => '6281234567890',
            'message' => 'Halo',
        ])
            ->assertOk()
            ->assertExactJson(['status' => true]);
    }

    public function test_fonnte_webhook_rejects_an_invalid_secret(): void
    {
        config(['services.fonnte.webhook_secret' => 'test-webhook-secret']);

        $this->postJson(route('fonnte.webhook.receive', ['secret' => 'wrong-secret']), [
            'sender' => '6281234567890',
            'message' => 'Halo',
        ])
            ->assertForbidden();
    }

    public function test_fonnte_webhook_requires_incoming_message_fields(): void
    {
        config(['services.fonnte.webhook_secret' => 'test-webhook-secret']);

        $this->postJson(route('fonnte.webhook.receive', ['secret' => 'test-webhook-secret']), [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['sender', 'message']);
    }
}
