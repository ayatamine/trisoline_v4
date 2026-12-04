<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Filesystem Disk
    |--------------------------------------------------------------------------
    |
    | Here you may specify the default filesystem disk that should be used
    | by the framework. The "local" disk, as well as a variety of cloud
    | based disks are available to your application. Just store away!
    |
    */

    'default' => env('FILESYSTEM_DISK', 'local'),

    /*
    |--------------------------------------------------------------------------
    | Filesystem Disks
    |--------------------------------------------------------------------------
    |
    | Here you may configure as many filesystem "disks" as you wish, and you
    | may even configure multiple disks of the same driver. Defaults have
    | been set up for each driver as an example of the required values.
    |
    | Supported Drivers: "local", "ftp", "sftp", "s3"
    |
    */

    'disks' => [

        'local' => [
            'driver' => 'local',
            'root' => storage_path('app'),
            'throw' => false,
        ],

        'public' => [
            'driver' => 'local',
            'root' => storage_path('app/public'),
            'url' => env('APP_URL').'/storage',
            'visibility' => 'public',
            'throw' => false,
        ],

        's3' => [
            'driver' => 's3',
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'region' => env('AWS_DEFAULT_REGION'),
            'bucket' => env('AWS_BUCKET'),
            'url' => env('AWS_URL'),
            'endpoint' => env('AWS_ENDPOINT'),
            'use_path_style_endpoint' => env('AWS_USE_PATH_STYLE_ENDPOINT', false),
            'throw' => true,
            'visibility' => 'private',
             'options'=>[
                 'ACL' => 'bucket-owner-full-control'     
                ]
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Symbolic Links
    |--------------------------------------------------------------------------
    |
    | Here you may configure the symbolic links that will be created when the
    | `storage:link` Artisan command is executed. The array keys should be
    | the locations of the links and the values should be their targets.
    |
    */

    'links' => [
        public_path('storage') => storage_path('app/public'),
        public_path('storage/services') => storage_path('app/public/services'),
        public_path('storage/svg') => storage_path('app/public/svg'),
        public_path('storage/portfolio') => storage_path('app/public/portfolio'),
        public_path('storage/testimonials') => storage_path('app/public/testimonials'),
        public_path('storage/products') => storage_path('app/public/products'),
        public_path('storage/discussions') => storage_path('app/public/discussions'),
        public_path('storage/quotas') => storage_path('app/public/quotas'),
        public_path('storage/orders') => storage_path('app/public/orders'),
        public_path('storage/shipping') => storage_path('app/public/shipping'),
        public_path('storage/blog') => storage_path('app/public/blog'),
        public_path('storage/blog-feature-images') => storage_path('app/public/blog-feature-images'),
        public_path('storage/client') => storage_path('app/public/client'),
        public_path('storage/clients_payments') => storage_path('app/public/clients_payments'),
        public_path('storage/complaints') => storage_path('app/public/complaints'),
    ],

];
