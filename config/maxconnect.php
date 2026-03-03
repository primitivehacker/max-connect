<?php

return [

    /*
    |--------------------------------------------------------------------------
    | MaxConnect API Configuration
    |--------------------------------------------------------------------------
    */

    'api_url' => env('MAXCONNECT_API_URL', 'https://test.maxconnect.dev/api'),
    'api_token' => env('MAXCONNECT_API_TOKEN', ''),

    'retry' => [
        'attempts' => (int) env('MAXCONNECT_API_RETRY_ATTEMPTS', 3),
        'delay_ms' => (int) env('MAXCONNECT_API_RETRY_DELAY_MS', 1000),
    ],

    'timeout' => env('MAXCONNECT_API_TIMEOUT', 10),

];
