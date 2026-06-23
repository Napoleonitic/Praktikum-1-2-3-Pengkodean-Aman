<?php

use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class ChargePaymentJob implements ShouldQueue
{
    use Dispatchable, Queueable;

    public $tries = 3;

    public function backoff(): array
    {
        return [10, 30, 60];
    }

    public function handle(): void
    {
        throw new Exception('Payment gateway timeout');
    }
}
