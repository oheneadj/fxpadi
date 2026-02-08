<?php

return [
    'price_cache_ttl' => [
        'crypto' => 300, // 5 minutes
        'stock' => 900,  // 15 minutes
    ],

    'api' => [
        'coingecko' => [
            'key' => env('COINGECKO_API_KEY'),
            'base_url' => 'https://api.coingecko.com/api/v3',
        ],
        'coinmarketcap' => [
            'key' => env('CMC_API_KEY'),
            'base_url' => 'https://pro-api.coinmarketcap.com/v1',
        ],
        'binance' => [
            'key' => env('BINANCE_API_KEY'),
            'secret' => env('BINANCE_API_SECRET'),
            'base_url' => 'https://api.binance.com',
        ],
        'alphavantage' => [
            'key' => env('ALPHA_VANTAGE_API_KEY'),
            'base_url' => 'https://www.alphavantage.co',
        ],
        'metals' => [
            'key' => env('METALS_API_KEY'),
            'base_url' => 'https://metals-api.com/api',
        ],
    ],

    'notifications' => [
        'telegram' => [
            'bot_token' => env('TELEGRAM_BOT_TOKEN'),
            'chat_id' => env('TELEGRAM_CHAT_ID'),
        ],
        'twilio' => [
            'sid' => env('TWILIO_SID'),
            'token' => env('TWILIO_AUTH_TOKEN'),
            'from' => env('TWILIO_FROM'),
        ],
    ],
];
