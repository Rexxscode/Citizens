<?php

return [
    'path' => env('FILAMENT_PATH', 'admin'),

    'auth' => [
        'guard' => env('FILAMENT_AUTH_GUARD', 'web'),
        'pages' => [
            'login' => \Filament\Http\Livewire\Auth\Login::class,
        ],
    ],

    'middleware' => [
        'auth' => [
            App\Http\Middleware\Authenticate::class,
            App\Http\Middleware\IsAdmin::class,
        ],
        'base' => [
            App\Http\Middleware\EncryptCookies::class,
            Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            Illuminate\Session\Middleware\StartSession::class,
            Illuminate\View\Middleware\ShareErrorsFromSession::class,
            App\Http\Middleware\VerifyCsrfToken::class,
            Illuminate\Routing\Middleware\SubstituteBindings::class,
            App\Http\Middleware\IsAdmin::class,
        ],
    ],

    'broadcasting' => [
        'channel' => env('FILAMENT_BROADCASTING_CHANNEL', 'filament'),
    ],

    'layout' => [
        'forms' => [
            'actions' => [
                'alignment' => 'left',
            ],
        ],
    ],
];
