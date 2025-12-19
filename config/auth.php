<?php

return [

    'defaults' => [
        'guard' => 'web',
        'passwords' => 'users',
    ],

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],

        'admin' => [
            'driver' => 'session',
            'provider' => 'admins',
        ],

        'lecturer' => [
            'driver' => 'session',
            'provider' => 'lecturers',
        ],

        'student' => [
            'driver' => 'session',
            'provider' => 'students',   // ← MUST BE 'students'
        ],
    ],

    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => App\Models\User::class,
        ],

        'admins' => [
            'driver' => 'eloquent',
            'model' => App\Models\Admin::class,
        ],

        'lecturers' => [
            'driver' => 'eloquent',
            'model' => App\Models\Lecturer::class,
        ],

        'students' => [
            'driver' => 'eloquent',
            'model' => App\Models\Student::class,   // ← MUST POINT TO Student MODEL
        ],
    ],

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => 10800,

];