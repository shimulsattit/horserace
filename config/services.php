<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Resend, Postmark, AWS, and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Horse racing data source
    |--------------------------------------------------------------------------
    |
    | "sample"  = seeded demo events only (default; no API key needed).
    | "formfav" = FormFav FREE API integration for demo/testing.
    |
    | FormFav free tier (1,000 requests/day, no card) is personal,
    | non-commercial use only — it must not power a public affiliate or
    | AdSense launch. See README "Free API (FormFav)" section.
    |
    */

    'racing' => [
        'data_source' => env('RACING_DATA_SOURCE', 'formfav'),
    ],

    'formfav' => [
        'key' => env('FORMFAV_API_KEY'),
        'base_url' => env('FORMFAV_BASE_URL', 'https://api.formfav.com/v1'),
        'timeout' => (int) env('FORMFAV_TIMEOUT', 15),
        'cache_ttl' => (int) env('FORMFAV_CACHE_TTL', 3600),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

];
