<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Router;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function revenueSeries()
    {
        $labels = [];
        $data = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = now()->startOfMonth()->subMonths($i);
            $labels[] = $month->format('M Y');
            $data[] = (float) Payment::where('status', Payment::STATUS_SUCCESS)
                ->whereYear('paid_at', $month->year)
                ->whereMonth('paid_at', $month->month)
                ->sum('amount');
        }

        return $this->ok(['labels' => $labels, 'data' => $data]);
    }

    public function stats()
    {
        $now = now();

        $revenueMonth = Payment::where('status', Payment::STATUS_SUCCESS)
            ->whereYear('paid_at', $now->year)
            ->whereMonth('paid_at', $now->month)
            ->sum('amount');

        return $this->ok([
            'customers' => Customer::count(),
            'active' => Customer::where('status', Customer::STATUS_ACTIVE)->count(),
            'isolated' => Customer::where('status', Customer::STATUS_ISOLATED)->count(),
            'unpaid_invoices' => Invoice::whereIn('status', [Invoice::STATUS_UNPAID, Invoice::STATUS_OVERDUE])->count(),
            'revenue_month' => (float) $revenueMonth,
            'routers_online' => Router::where('status', 'online')->count(),
            'routers_total' => Router::count(),
            'pppoe' => Customer::where('type', 'pppoe')->count(),
            'hotspot' => Customer::where('type', 'hotspot')->count(),
        ]);
    }
}
