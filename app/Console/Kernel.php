<?php

namespace App\Console;

use App\Jobs\CreditDailyReturns;
use App\Jobs\MatureInvestments;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule): void
    {
        $schedule->job(new CreditDailyReturns())->dailyAt('00:01');
        $schedule->job(new MatureInvestments())->dailyAt('00:05');
    }
}
