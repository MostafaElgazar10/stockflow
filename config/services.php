
<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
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

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Paymob Payment Gateway
    |--------------------------------------------------------------------------
    */

    'paymob' => [

        // API Base URL
        'base_url' => env(
            'PAYMOB_BASE_URL',
            'https://accept.paymob.com'
        ),

        // API Credentials
        'secret_key' => env('PAYMOB_SECRET_KEY'),

        'public_key' => env('PAYMOB_PUBLIC_KEY'),

        'hmac_secret' => env('PAYMOB_HMAC_SECRET'),

        // Payment Integration IDs
        'integration_ids' => [
            'card' => env('PAYMOB_CARD_INTEGRATION_ID'),
            'wallet' => env('PAYMOB_WALLET_INTEGRATION_ID'),
        ],

        // Webhook URL
        'notification_url' => env(
            'PAYMOB_NOTIFICATION_URL'
        ),

        // Customer Redirect URL
        'redirection_url' => env(
            'PAYMOB_REDIRECTION_URL'
        ),

    ],

];
