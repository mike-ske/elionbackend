<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class CreditDailyReturns implements ShouldQueue
{
    use Queueable;

    public function handle(): void
    {
        // Iterate active investments, credit daily returns, and generate return transactions.
    }
}
