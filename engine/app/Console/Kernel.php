<?php

namespace App\Console;

use App\Console\Commands\AutoIsolir;
use App\Console\Commands\GenerateInvoices;
use App\Console\Commands\MarkOverdue;
use Illuminate\Console\Scheduling\Schedule;
use Laravel\Lumen\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected $commands = [
        GenerateInvoices::class,
        MarkOverdue::class,
        AutoIsolir::class,
    ];

    protected function schedule(Schedule $schedule)
    {
        // Run daily; ordering matters: generate -> overdue -> isolir.
        $schedule->command('billing:generate-invoices')->dailyAt('01:00')->withoutOverlapping();
        $schedule->command('billing:mark-overdue')->dailyAt('01:10')->withoutOverlapping();
        $schedule->command('billing:auto-isolir')->dailyAt('01:20')->withoutOverlapping();
    }
}
