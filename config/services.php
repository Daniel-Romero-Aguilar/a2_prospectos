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

    'denue' => [
        'token' => env('DENUE_API'),
    ],

    'analytics' => [
        'url' => rtrim((string) env('A2_ANALYTICS_API_URL'), '/'),
        'project_id' => env('A2_GOOGLE_PROJECT_ID'),
        'client_email' => env('A2_GOOGLE_CLIENT_EMAIL'),
        'private_key' => str_replace('\\n', "\n", (string) env('A2_GOOGLE_PRIVATE_KEY')),
    ],

    'prospectos' => [
        'url' => rtrim((string) env('A2_PROSPECTOS_API_URL'), '/'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

];
