<?php

return [
    // Base URL of the Lumen backend REST API.
    'url' => rtrim(env('ENGINE_URL', 'http://127.0.0.1:8001/api/v1'), '/'),

    // Request timeout in seconds.
    'timeout' => (int) env('ENGINE_TIMEOUT', 20),
];
