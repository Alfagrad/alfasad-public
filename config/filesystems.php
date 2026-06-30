<?php

$pathPrefix = '/storage/ut_1c8/';

$storagePath = 'storage';

$permissions = [
    'file' => [
        'public' => 0644,
        'private' => 0644,
    ],
    'dir' => [
        'public' => 0755,
        'private' => 0755,
    ],
];

return [

    'paths' => [
        'prefix' => $pathPrefix,
        'input' => $pathPrefix.'common/',
        'brands' => $pathPrefix.'brand-logo/',
        'categories' => $pathPrefix.'category-images/',
        'items' => $pathPrefix.'item-images/',
        'guides' => $pathPrefix.'item-guides/',
        'partners_logos' => $pathPrefix.'partner-logo/',
        'schemes' => $pathPrefix.'scheme-images/',

        'no-image' => '/storage/no-image.jpg',
    ],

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
            'root' => public_path('/app'),
            //            'root' => storage_path('app'),
            //            'permissions' => [
            //                'file' => [
            //                    'public' => 0644,
            //                    'private' => 0600,
            //                ],
            //                'dir' => [
            //                    'public' => 0777,
            //                    'private' => 0777,
            //                ],
            //            ],
            'throw' => false,
        ],

        'local2' => [
            'driver' => 'local',
            'root' => public_path('/../1c8.alfastok.by/storage'),
            'url' => env('APP_URL2').'/storage',
            //            'root' => storage_path('app'),
            //            'permissions' => [
            //                'file' => [
            //                    'public' => 0644,
            //                    'private' => 0600,
            //                ],
            //                'dir' => [
            //                    'public' => 0777,
            //                    'private' => 0777,
            //                ],
            //            ],
            'throw' => false,
        ],
        'alfastokBy' => [
            'driver' => 'local',
            'root' => public_path('/../alfastok.by/storage'),
            'url' => env('APP_URL3').'/storage',
            //            'root' => storage_path('app'),
            //            'permissions' => [
            //                'file' => [
            //                    'public' => 0644,
            //                    'private' => 0600,
            //                ],
            //                'dir' => [
            //                    'public' => 0777,
            //                    'private' => 0777,
            //                ],
            //            ],
            'throw' => false,
        ],

        'marketing' => [
            'driver' => 'local',
            ...(env('APP_ENV') === 'dev' ? [
                'root' => storage_path('app/public/marketing'),
                'url' => env('APP_URL').'/storage/marketing',
            ] : [
                'root' => implode(DIRECTORY_SEPARATOR, [dirname(base_path()), config('app.name'), $storagePath, 'marketing']),
                'url' => implode(DIRECTORY_SEPARATOR, [env('APP_URL'), $storagePath, 'marketing']),
            ]),
            'permissions' => $permissions,
            'throw' => false,
        ],

        'private_to_public' => [
            'driver' => 'local',
            'root' => sprintf('../%s/', config('app.name')),
            'url' => env('APP_URL'),
            //            'root' => storage_path('app'),
            //            'permissions' => [
            //                'file' => [
            //                    'public' => 0644,
            //                    'private' => 0600,
            //                ],
            //                'dir' => [
            //                    'public' => 0777,
            //                    'private' => 0777,
            //                ],
            //            ],
            'throw' => false,
        ],

        'public' => [
            'driver' => 'local',
            'root' => storage_path('app/public'),
            'url' => env('APP_URL').'../../storage',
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
            'throw' => false,
        ],

        'storage' => [
            'driver' => 'local',
            'root' => storage_path(),
            'permissions' => $permissions,
            'throw' => false,
        ],

        'ut_1c8' => [
            'driver' => 'local',
            ...(env('APP_ENV') === 'dev' ? [
                'root' => storage_path('app/public/ut_1c8'),
                'url' => env('APP_URL').'/storage/ut_1c8',
            ] : [
                'root' => implode(DIRECTORY_SEPARATOR, [dirname(base_path()), config('app.name'), $storagePath, 'ut_1c8']),
                'url' => implode(DIRECTORY_SEPARATOR, [env('APP_URL'), $storagePath, 'ut_1c8']),
            ]),
            'permissions' => $permissions,
            'throw' => false,
        ],

        'ut' => [
            'driver' => 'local',
            'root' => public_path($pathPrefix),
            'url' => env('APP_URL'),
            //            'root' => storage_path('app'),
            'permissions' => [
                'file' => [
                    'public' => 0704,
                    'private' => 0704,
                ],
                'dir' => [
                    'public' => 0701,
                    'private' => 0701,
                ],
            ],
            'throw' => false,
        ],

        'ut_job' => [
            'driver' => 'local',
            'root' => public_path(sprintf('../../%s/%s', config('app.name'), $pathPrefix)),
            'url' => env('APP_URL'),
            //            'root' => storage_path('app'),
            'permissions' => [
                'file' => [
                    'public' => 0644,
                    'private' => 0644,
                ],
                'dir' => [
                    'public' => 0755,
                    'private' => 0755,
                ],
            ],
            'throw' => false,
        ],

        'service' => [
            'driver' => 'local',
            ...(env('APP_ENV') === 'dev' ? [
                'root' => storage_path('app/public/service-images'),
                'url' => env('APP_URL').'/storage/service-images',
            ] : [
                'root' => implode(DIRECTORY_SEPARATOR, [dirname(base_path()), config('app.name'), $storagePath, 'service-images']),
                'url' => implode(DIRECTORY_SEPARATOR, [env('APP_URL'), $storagePath, 'service-images']),
            ]),
            'permissions' => $permissions,
            'throw' => false,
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
    ],

];
