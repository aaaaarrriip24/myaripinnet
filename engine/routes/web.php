<?php

/** @var \Laravel\Lumen\Routing\Router $router */

/*
|--------------------------------------------------------------------------
| API Routes (prefix: /api/v1)
|--------------------------------------------------------------------------
*/

$router->get('/ping', function () {
    return response()->json([
        'message' => 'pong',
        'data' => [
            'service' => 'mikrotik-billing-engine',
            'time' => now()->toIso8601String(),
        ],
    ]);
});

// --- Public payment webhooks (signature-verified, no bearer token) ---
$router->post('/webhooks/midtrans', 'WebhookController@midtrans');

// --- Authentication ---
$router->post('/auth/login', 'AuthController@login');

$router->group(['middleware' => 'auth'], function () use ($router) {
    $router->get('/auth/me', 'AuthController@me');
    $router->post('/auth/logout', 'AuthController@logout');

    // P1+ resource routes are registered here.
    require __DIR__.'/api.php';
});
