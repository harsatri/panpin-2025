<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    */

    'telegram' => [
        // Backwards compatible keys: TOKEN or BOT_TOKEN
        'token' => env('TELEGRAM_BOT_TOKEN'),
        'bot_token' => env('TELEGRAM_BOT_TOKEN'),
        'chat_id' => env('TELEGRAM_CHAT_ID'),
        'api_url' => env('TELEGRAM_API_URL', 'https://api.telegram.org'),
    ],

    'whatsapp' => [
        // Fonnte provider configuration
        'provider' => env('WHATSAPP_PROVIDER', 'fonnte'),
        // Try new FONNTE_TOKEN, then fallback to legacy WHATSAPP_API_TOKEN env var
        'token' => env('FONNTE_TOKEN', env('WHATSAPP_API_TOKEN')),
        'api_url' => env('FONNTE_API_URL', env('WHATSAPP_API_URL', 'https://api.fonnte.com')),
        'country_code' => env('WHATSAPP_COUNTRY_CODE', '62'),
    ],

];
