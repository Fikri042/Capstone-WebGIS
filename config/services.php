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

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    // Chatbot Opalla (diatur lewat .env)
    'opalla' => [
        'url' => env('OPALLA_URL'),
        'key' => env('OPALLA_API_KEY'),
        'auth_header' => env('OPALLA_AUTH_HEADER', 'Authorization'),
        'auth_prefix' => env('OPALLA_AUTH_PREFIX', 'Bearer '),
        'message_field' => env('OPALLA_MESSAGE_FIELD', 'message'),
        'reply_path' => env('OPALLA_REPLY_PATH', 'reply'),
        'timeout' => env('OPALLA_TIMEOUT', 20),
    ],

];