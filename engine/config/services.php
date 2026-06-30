<?php

return [
    'payment_gateway' => env('PAYMENT_GATEWAY', 'midtrans'),

    'midtrans' => [
        'server_key' => env('MIDTRANS_SERVER_KEY'),
        'client_key' => env('MIDTRANS_CLIENT_KEY'),
        'is_production' => (bool) env('MIDTRANS_IS_PRODUCTION', false),
    ],

    'tripay' => [
        'api_key' => env('TRIPAY_API_KEY'),
        'private_key' => env('TRIPAY_PRIVATE_KEY'),
        'merchant_code' => env('TRIPAY_MERCHANT_CODE'),
        'is_production' => (bool) env('TRIPAY_IS_PRODUCTION', false),
    ],

    'wa_gateway' => env('WA_GATEWAY', 'fonnte'),

    'fonnte' => [
        'token' => env('WA_FONNTE_TOKEN'),
        'endpoint' => env('WA_FONNTE_ENDPOINT', 'https://api.fonnte.com/send'),
    ],

    'wablas' => [
        'token' => env('WA_WABLAS_TOKEN'),
        'domain' => env('WA_WABLAS_DOMAIN', 'https://console.wablas.com'),
    ],
];
