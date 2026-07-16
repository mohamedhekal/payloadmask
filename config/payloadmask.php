<?php

declare(strict_types=1);

return [
    'replacement' => env('PAYLOADMASK_REPLACEMENT', '[REDACTED]'),

    'max_depth' => (int) env('PAYLOADMASK_MAX_DEPTH', 32),

    /*
    |--------------------------------------------------------------------------
    | Exact / partial key matchers (case-insensitive)
    |--------------------------------------------------------------------------
    */
    'keys' => [
        'password',
        'password_confirmation',
        'secret',
        'token',
        'access_token',
        'refresh_token',
        'api_key',
        'apikey',
        'authorization',
        'card_number',
        'cardnumber',
        'cvv',
        'cvc',
        'ssn',
        'private_key',
        'client_secret',
    ],

    /*
    |--------------------------------------------------------------------------
    | Dot-path matchers, e.g. "user.credentials.secret"
    |--------------------------------------------------------------------------
    */
    'paths' => [],

    /*
    |--------------------------------------------------------------------------
    | Regex patterns applied to string values
    |--------------------------------------------------------------------------
    */
    'patterns' => [
        // Visa/Mastercard-ish sequences (coarse; not a full PCI validator)
        '/\b(?:\d[ -]*?){13,19}\b/',
        // Bearer tokens in free text
        '/\bBearer\s+[A-Za-z0-9\-._~+\/]+=*/i',
    ],

    /*
    |--------------------------------------------------------------------------
    | Presets to merge into keys/patterns
    |--------------------------------------------------------------------------
    |
    | Available: pci, auth
    |
    */
    'presets' => ['auth', 'pci'],

    'logging' => [
        'enabled' => env('PAYLOADMASK_LOGGING', true),
    ],
];
