<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use App\Console\Commands\CekKadaluarsaStrSip;

class Kernel extends ConsoleKernel
{
    protected $commands = [
        CekKadaluarsaStrSip::class,
    ];

    protected function schedule(Schedule $schedule): void
    {
        $schedule->command('notif:cek-str-sip')->daily();
    }
}
