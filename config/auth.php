<?php

use App\Models\User;
use App\Models\Penyewa;

return [

    'defaults' => [
        'guard' => 'web',
        'passwords' => 'users',
    ],

    /*
    |--------------------------
    | GUARDS
    |--------------------------
    */
    'guards' => [

        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],

        'penyewa' => [
            'driver' => 'session',
            'provider' => 'penyewa',
        ],
    ],

    /*
    |--------------------------
    | PROVIDERS (INI HARUS SATU SAJA)
    |--------------------------
    */
    'providers' => [

        'users' => [
            'driver' => 'eloquent',
            'model' => User::class,
        ],

        'penyewa' => [
            'driver' => 'eloquent',
            'model' => Penyewa::class,
        ],
    ],

    /*
    |--------------------------
    | PASSWORDS
    |--------------------------
    */
    'passwords' => [

        'users' => [
            'provider' => 'users',
            'table' => 'password_reset_tokens',
            'expire' => 60,
        ],
    ],

    'password_timeout' => 10800,
];