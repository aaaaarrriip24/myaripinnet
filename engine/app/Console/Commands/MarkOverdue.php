<?php

namespace App\Console\Commands;

use App\Services\BillingService;
use Illuminate\Console\Command;

class MarkOverdue extends Command
{
    protected $signature = 'billing:mark-overdue';

    protected $description = 'Tandai tagihan belum bayar yang melewati jatuh tempo sebagai overdue.';

    public function handle(BillingService $billing): int
    {
        $count = $billing->markOverdue();

        $this->info("{$count} tagihan ditandai overdue.");

        return 0;
    }
}
