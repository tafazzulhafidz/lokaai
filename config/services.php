<?php

return [

    'groq' => [
        'api_key' => env('GROQ_API_KEY'),
        'model' => env('GROQ_MODEL'),
    ],

    'cultural_media' => [
        'driver' => env('CULTURE_MEDIA_DRIVER', 'local'),
        'disk' => env('CULTURE_MEDIA_DISK', 'culture_media'),
        'supabase_url' => env('SUPABASE_STORAGE_URL'),
        'supabase_key' => env('SUPABASE_STORAGE_SERVICE_KEY'),
        'supabase_bucket' => env('SUPABASE_STORAGE_BUCKET', 'lokaai-culture-media'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
        'scheme' => 'https',
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

];
