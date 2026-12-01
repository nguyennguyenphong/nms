<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Admin Panel URL Prefix
    |--------------------------------------------------------------------------
    | This value determines the URL prefix for accessing the admin panel.
    | You can set this in your ".env" file to customize the admin URL.
    |--------------------------------------------------------------------------
    */

    'prefix' => env('ADMIN_PREFIX', 'admin'),

    /*
    |--------------------------------------------------------------------------
    | Session Inactivity Timeout (Seconds)
    |--------------------------------------------------------------------------
    | Number of seconds of inactivity before an admin or staff user is
    | automatically logged out and redirected to the login page.
    | Default: 900 seconds (15 minutes).
    |--------------------------------------------------------------------------
    */
    'session_timeout' => (int) env('ADMIN_SESSION_TIMEOUT', 900),

    'bootstrap_admin' => [
        'username' => env('ADMIN_BOOTSTRAP_USERNAME', 'systemadmin'),
        'email' => env('ADMIN_BOOTSTRAP_EMAIL'),
        'password' => env('ADMIN_BOOTSTRAP_PASSWORD'),
    ],
];
