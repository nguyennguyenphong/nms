<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Default ID Generator Type
    |--------------------------------------------------------------------------
    | You can configure the ID type you want to use system-wide:
    | 'timestamp' : Format YYYYMMDDHHmmss + random (Similar to VTV)
    | 'snowflake' : Standard 64-bit integer Snowflake format
    */
    'default' => 'timestamp',

    'timestamp' => [
        // Number of random digits appended to the end (e.g., 4 digits means from 0000 to 9999)
        'random_digits' => 3,
    ],
];
