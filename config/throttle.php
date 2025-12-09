<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Login Throttling
    |--------------------------------------------------------------------------
    |
    | Here you may configure the rate limiting settings for login attempts.
    | This helps prevent brute force attacks on your authentication system.
    |
    */

    'login' => [
        'max_attempts' => env('LOGIN_MAX_ATTEMPTS', 5),
        'decay_minutes' => env('LOGIN_DECAY_MINUTES', 1),
    ],

    /*
    |--------------------------------------------------------------------------
    | Password Reset Throttling
    |--------------------------------------------------------------------------
    |
    | Configure rate limiting for password reset requests to prevent abuse.
    |
    */

    'password_reset' => [
        'max_attempts' => env('PASSWORD_RESET_MAX_ATTEMPTS', 3),
        'decay_minutes' => env('PASSWORD_RESET_DECAY_MINUTES', 5),
    ],

    /*
    |--------------------------------------------------------------------------
    | Registration Throttling
    |--------------------------------------------------------------------------
    |
    | Configure rate limiting for registration attempts to prevent spam.
    |
    */

    'registration' => [
        'max_attempts' => env('REGISTRATION_MAX_ATTEMPTS', 3),
        'decay_minutes' => env('REGISTRATION_DECAY_MINUTES', 10),
    ],
];
