<?php

namespace App\Jobs;

use App\Services\FonnteWhatsAppApi;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendPaymentPaidWhatsApp implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public function __construct(
        public string $phoneNumber,
        public string $message,
    ) {}

    public function handle(FonnteWhatsAppApi $api): void
    {
        try {
            $api->sendMessage($this->phoneNumber, $this->message);
        } catch (\Throwable $exception) {
            report($exception);
        }
    }
}
