<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Native UI Default
    |--------------------------------------------------------------------------
    |
    | If you don't set a native ui when using a "Native" class the default mobile
    | will replace automatically.
    |
    */

    'nativeUiDefault' => 'default',

    /*
    |--------------------------------------------------------------------------
    | Layout Default
    |--------------------------------------------------------------------------
    |
    | If you don't set a layout when using a "Native" class the default layout
    | will replace automatically.
    |
    */

    'layoutDefault' => 'default',

    /*
    |--------------------------------------------------------------------------
    | Path to lookup native ui
    |--------------------------------------------------------------------------
    |
    | The root path contains ui collections.
    |
    */

    'nativeUiDir' => 'ui',

    /*
    |--------------------------------------------------------------------------
    | A pieces of native ui collections
    |--------------------------------------------------------------------------
    |
    | Inside a native ui path we need to set up directories to
    | keep "Layouts", "assets" and "Partials".
    |
    */

    'containerDir' => [
        'layout' => 'views/native/Layouts',
        'asset' => '',
        'partial' => 'views/native/Partials',
        'view' => 'views',
    ],

    /*
    |--------------------------------------------------------------------------
    | Listener from events
    |--------------------------------------------------------------------------
    |
    | You can hook a mobile when event fired on activities
    | this is cool feature to set up a title, meta, default styles and scripts.
    |
    */

    'events' => [],

    'public_native_ui_name' => env('APP_NATIVE_UI_PUBLIC_NAME'),

    'templates' => [
        'default' => 'Default',
    ],

    'apply_safe_area_in_mobile' => env('APPLY_SAFE_AREA_IN_MOBILE', true),
];
