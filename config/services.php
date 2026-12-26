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

    // Bio con IA del editor. El alias "latest" evita que un modelo retirado devuelva 404.
    'gemini' => [
        'key' => env('GEMINI_API_KEY'),
        'model' => env('DAUNTOQUE_AI_MODEL', env('GEMINI_MODEL', 'gemini-flash-latest')),
        'timeout' => 15,
    ],

    // Google Calendar de la agenda (OAuth web). Ver docs: crear el cliente en Google Cloud Console
    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect' => env('GOOGLE_REDIRECT_URI', rtrim(env('APP_URL', 'http://localhost'), '/') . '/dashboard/agenda/google/volver'),
        'timeout' => 10,
    ],

    // Pagos en Estados Unidos. Lo normal es pegar las llaves en /admin/pagos (quedan cifradas); estas son la alternativa por .env
    'paypal' => [
        'client_id' => env('PAYPAL_CLIENT_ID'),
        'secret' => env('PAYPAL_SECRET'),
        'webhook_id' => env('PAYPAL_WEBHOOK_ID'),
        'modo' => env('PAYPAL_MODO', 'sandbox'), // live o sandbox
        'timeout' => 15,
    ],

    // Pagos en Colombia. Llaves en el panel de Bold > Integraciones.
    'bold' => [
        'api_key' => env('BOLD_API_KEY'),
        // Llave secreta: firma los webhooks. En modo de pruebas Bold firma con una llave vacía.
        'secret' => env('BOLD_SECRET_KEY', ''),
        // Solo para el modo de pruebas de Bold (firma con llave vacía). En producción debe quedar en false.
        'firma_vacia' => (bool) env('BOLD_FIRMA_VACIA', false),
        'url' => env('BOLD_API_URL', 'https://integrations.api.bold.co'),
        'timeout' => 15,
    ],

];
