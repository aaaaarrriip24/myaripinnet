<?php

namespace App\Console\Commands;

use App\Services\BillingService;
use Illuminate\Console\Command;

class GenerateInvoices extends Command
{
    protected $signature = 'billing:generate-invoices';

    protected $description = 'Buat tagihan untuk pelanggan yang mendekati jatuh tempo (idempoten).';

    public function handle(BillingService $billing): int
    {
        $created = $billing->generateDueInvoices();

        $this->info(count($created).' tagihan dibuat.'.(count($created) ? ' ('.implode(', ', $created).')' : ''));

        return 0;
    }
}
