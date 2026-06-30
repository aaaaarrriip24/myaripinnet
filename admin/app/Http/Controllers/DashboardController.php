<?php

namespace App\Http\Controllers;

use App\Exceptions\ApiException;
use App\Services\EngineApi;

class DashboardController extends Controller
{
    public function __construct(private EngineApi $api) {}

    public function index()
    {
        $user = session('user');

        $stats = [
            'customers' => 0, 'active' => 0, 'isolated' => 0,
            'unpaid_invoices' => 0, 'revenue_month' => 0, 'routers_online' => 0,
        ];
        $revenue = ['labels' => [], 'data' => []];

        try {
            $stats = array_merge($stats, $this->api->get('/dashboard/stats')['data'] ?? []);
            $revenue = $this->api->get('/dashboard/revenue-series')['data'] ?? $revenue;
        } catch (ApiException $e) {
            // keep defaults if the engine is unreachable
        }

        return view('dashboard', compact('user', 'stats', 'revenue'));
    }
}
