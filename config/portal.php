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

    /*
    |--------------------------------------------------------------------------
    | Media Disk
    |--------------------------------------------------------------------------
    |
    | Disk used to store uploaded artwork and exhibition files. Use "public"
    | for local development or "s3" when deploying with Supabase Storage.
    |
    */

    'media_disk' => env('MEDIA_DISK', 'public'),

];
