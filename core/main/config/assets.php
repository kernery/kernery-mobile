<?php

return [
    'offline' => env('ASSETS_OFFLINE', true), // bool
    'enable_version' => env('ASSETS_ENABLE_VERSION', true), // bool
    'version' => env('ASSETS_VERSION', get_app_version()), // versionize assets
    'scripts' => [
        // 'app-js'
    ],
    'styles' => [],
    'resources' => [
        'scripts' => [
            /* 'app-js' => [
                'use_cdn' => false,
                'location' => 'footer',
                'src' => [
                    'local' => '/core/main/js/app-bundle.js',
                ],
            ] */
        ],
        'styles' => [
            
        ],
    ],
];
