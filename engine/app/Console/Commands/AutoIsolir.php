<?php

namespace App\Console\Commands;

use App\Services\BillingService;
use Illuminate\Console\Command;

class AutoIsolir extends Command
{
    protected $signature = 'billing:auto-isolir';

    protected $description = 'Isolir pelanggan yang menunggak melewati masa tenggang (grace period).';

    public function handle(BillingService $billing): int
    {
        $isolated = $billing->autoIsolir();

        $this->info(count($isolated).' pelanggan diisolir.'.(count($isolated) ? ' ('.implode(', ', $isolated).')' : ''));

        return 0;
    }
}
