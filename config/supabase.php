<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Supabase REST API Configuration
    |--------------------------------------------------------------------------
    |
    | Used for querying Supabase via the PostgREST API.
    |
    */

    'url' => env('SUPABASE_URL', ''),
    'key' => env('SUPABASE_KEY', ''),

    /*
    |--------------------------------------------------------------------------
    | Supabase Direct Database Connection
    |--------------------------------------------------------------------------
    |
    | Used for connecting directly to the Supabase PostgreSQL database.
    |
    */

    'db' => [
        'host' => env('SUPABASE_DB_HOST', ''),
        'port' => env('SUPABASE_DB_PORT', 5432),
        'database' => env('SUPABASE_DB_DATABASE', 'postgres'),
        'username' => env('SUPABASE_DB_USERNAME', 'postgres'),
        'password' => env('SUPABASE_DB_PASSWORD', ''),
    ],

];
