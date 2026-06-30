<?php

return [
    'name' => env('APP_NAME', 'Mikrotik Billing Engine'),
    'env' => env('APP_ENV', 'production'),
    'debug' => (bool) env('APP_DEBUG', false),
    'url' => env('APP_URL', 'http://localhost'),
    'timezone' => env('APP_TIMEZONE', 'UTC'),
    'locale' => 'en',
    'fallback_locale' => 'en',

    // Required by the Encryption service (router & PPPoE password encryption).
    'key' => env('APP_KEY'),
    'cipher' => 'AES-256-CBC',
];
