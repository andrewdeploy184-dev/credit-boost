<?php

return [
    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
        'scheme' => 'https',
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'payhero' => [
        'api_key' => env('PAYHERO_API_KEY'),
        'api_secret' => env('PAYHERO_API_SECRET'),
        'base_url' => env('PAYHERO_BASE_URL', 'https://api.payhero.co.ke/v1'),
        'callback_url' => env('PAYHERO_CALLBACK_URL'),
    ],
];
