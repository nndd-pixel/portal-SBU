<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Initial Administrator Account
    |--------------------------------------------------------------------------
    |
    | These values are used by AdminSeeder to create the initial admin account.
    | Credentials are kept in the environment file, never hard-coded in source.
    |
    */

    'admin' => [
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],

];
