<?php

return [
    // api  = talk to real RouterOS via the API
    // fake = in-memory no-op driver (tests / dev without a router)
    'driver' => env('MIKROTIK_DRIVER', 'api'),

    'timeout' => (int) env('MIKROTIK_TIMEOUT', 5),
    'attempts' => (int) env('MIKROTIK_ATTEMPTS', 1),
];
