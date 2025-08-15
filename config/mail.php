<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Default Mailer
    |--------------------------------------------------------------------------
    |
    | Configuramos 'smtp' como predeterminado para Gmail
    |
    */
    'default' => env('MAIL_MAILER', 'smtp'),

    /*
    |--------------------------------------------------------------------------
    | Mailer Configurations
    |--------------------------------------------------------------------------
    |
    | Configuración optimizada para Gmail con manejo de errores
    |
    */
    'mailers' => [
        'smtp' => [
            'transport' => 'smtp',
            'scheme' => env('MAIL_SCHEME'),
            'url' => env('MAIL_URL'),
            'host' => env('MAIL_HOST', 'sandbox.smtp.mailtrap.io'),
            'port' => env('MAIL_PORT', 2525),
            'encryption' => env('MAIL_ENCRYPTION', null),
            'username' => env('MAIL_USERNAME'),
            'password' => env('MAIL_PASSWORD'),
            'timeout' => 30,
            'auth_mode' => null,
            'local_domain' => env('MAIL_EHLO_DOMAIN', parse_url((string) env('APP_URL', 'http://localhost'), PHP_URL_HOST)),
        ],

        'log' => [
            'transport' => 'log',
            'channel' => env('MAIL_LOG_CHANNEL'),
        ],

        'failover' => [
            'transport' => 'failover',
            'mailers' => [
                'smtp',
                'log', // Fallback a log si SMTP falla
            ],
            'retry_after' => 30, // 30 segundos entre reintentos
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Global "From" Address
    |--------------------------------------------------------------------------
    |
    | Configuración del remitente para Gmail
    |
    */
    'from' => [
        'address' => env('MAIL_FROM_ADDRESS', 'noreply@tickets.local'),
        'name' => env('MAIL_FROM_NAME', 'Sistema de Tickets'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Rate Limiting
    |--------------------------------------------------------------------------
    |
    | Configuración optimizada para Mailtrap (desarrollo)
    |
    */
    'rate_limiting' => [
        'enabled' => env('MAIL_RATE_LIMIT_ENABLED', false), // Deshabilitado para Mailtrap
        'max_emails' => 100, // Mailtrap permite hasta 100 emails/mes en plan gratuito
        'decay_minutes' => 1,
    ],
];