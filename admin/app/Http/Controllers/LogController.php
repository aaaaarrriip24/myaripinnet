<?php

namespace App\Http\Controllers;

use App\Services\EngineApi;
use Illuminate\Http\Request;

class LogController extends Controller
{
    public function __construct(private EngineApi $api) {}

    public function index(Request $request)
    {
        $tab = $request->query('tab', 'mikrotik');
        $endpoint = match ($tab) {
            'notifications' => '/logs/notifications',
            'activity' => '/logs/activity',
            default => '/logs/mikrotik',
        };

        $res = $this->api->get($endpoint, $request->only('page'));

        return view('logs.index', [
            'logs' => $res['data'] ?? [],
            'meta' => $res['meta'] ?? [],
            'tab' => $tab,
        ]);
    }
}
