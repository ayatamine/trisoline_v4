<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | Here you may configure your settings for cross-origin resource sharing
    | or "CORS". This determines what cross-origin operations may execute
    | in web browsers. You are free to adjust these settings as needed.
    |
    | To learn more: https://developer.mozilla.org/en-US/docs/Web/HTTP/CORS
    |
    */

    'paths' => ['api/v1/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['*'],

    'allowed_origins' => ['*',env('APP_URL').'/_filepond/scripts?v=1.2.3','https://trisolinemain.s3.amazonaws.com/','https://trisolinemain.s3.us-east-1.amazonaws.com'],

    'allowed_origins_patterns' => [],

    'allowed_headers' =>  [
        'Content-Type',
        'Authorization',
        'X-Requested-With',
        'Accept',
        'Origin',
        'Cache-Control',
        'User-Agent',
        'X-CSRF-Token',
        'If-Modified-Since',
        'Range',
        'X-Authorization'
        // "*"
    ],

    'exposed_headers' => [],

    'max_age' => 3600,

    'supports_credentials' => true,

];
