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

    'google_flow' => [
        'endpoint' => env('GOOGLE_FLOW_ENDPOINT'),
        'authorization' => env('GOOGLE_FLOW_AUTHORIZATION'),
        'cookie' => env('GOOGLE_FLOW_COOKIE'),
        'client_data' => env('GOOGLE_FLOW_CLIENT_DATA'),
        'recaptcha_token' => env('GOOGLE_FLOW_RECAPTCHA_TOKEN'),
        'project_id' => env('GOOGLE_FLOW_PROJECT_ID'),
        'tool' => env('GOOGLE_FLOW_TOOL', 'PINHOLE'),
        'image_model' => env('GOOGLE_FLOW_IMAGE_MODEL', 'IMAGEN_3_5'),
        'aspect_ratio' => env('GOOGLE_FLOW_ASPECT_RATIO', 'IMAGE_ASPECT_RATIO_LANDSCAPE'),
    ],

];
