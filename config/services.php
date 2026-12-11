<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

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

    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect_uri' => env('GOOGLE_REDIRECT_URI'),
        'auto_sync' => env('GOOGLE_CALENDAR_AUTO_SYNC', true),
        'scopes' => [
            'https://www.googleapis.com/auth/calendar.events',
        ],
    ],

    'whatsapp' => [
        'verify_token' => env('WHATSAPP_VERIFY_TOKEN', 'fablead_whatsapp_verify'),
    ],

    'whatsapp_session' => [
        'url' => env('WHATSAPP_SESSION_URL', 'http://127.0.0.1:3004'),
        'secret' => env('WHATSAPP_SESSION_SECRET', 'insurance_crm_wa_session_secret_2026'),
        'timeout' => (int) env('WHATSAPP_SESSION_TIMEOUT', 15),
    ],

    'gemini' => [
        'key' => env('GEMINI_API_KEY'),
    ],

];
