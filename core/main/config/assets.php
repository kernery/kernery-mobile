<?php

return [
    'offline' => env('ASSETS_OFFLINE', true),
    'enable_version' => env('ASSETS_ENABLE_VERSION', true),
    'version' => env('ASSETS_VERSION', get_app_version()),
    'scripts' => [],
    'styles' => [],
    'resources' => [
        'scripts' => [],
        'styles' => [],
    ],
];
