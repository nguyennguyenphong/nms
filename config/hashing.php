<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Default Hashing Driver
    |--------------------------------------------------------------------------
    |
    | This option controls the default hashing driver that will be used to
    | hash passwords for your application. By default, the bcrypt algorithm
    | is used; however, you remain free to modify this option if you wish.
    |
    | -> "argon2id"
    |*/

    'driver' => 'argon2id',

    'argon2id' => [
        'memory' => 65536,   // 64 MB
        'threads' => 4,
        'time' => 4,
    ],
];
