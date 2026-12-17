<?php

return [
    'app_home_page' => env('APP_HOME_PAGE', '/home'), // Enforces default route to a defined path
    'app_name' => env('APP_NAME', 'Kernery Mobile'),
    'max_execution_time' => env('MAX_EXECUTION_TIME', -1),
    'app_redirect_404_to_homepage' => env('APP_REDIRECT_404_TO_HOME', false), // Resolve 404 to home path
    'app_memory_limit' => env('APP_MEMORY_LIMIT', 300),
    'app_locale' => env('APP_LOCALE', 'en'),
    'disable_verify_csrf_token' => env('APP_DISABLE_VERIFY_CSRF_TOKEN', false), // For <native> webview embeded from blade file to native view
    'enable_less_secure_app' => env('ENABLE_LESS_SECURE_APP', false), // Sanitize and clean value or content in app 
    'enable_ini_set' => env('APP_ENABLE_INI_SET', true),
    'using_uuids_for_id' => env('APP_USING_UUIDS_FOR_ID', true),
    'using_ulids_for_id' => env('APP_USING_ULIDS_FOR_ID', false),
    'type_id' => env('APP_USING_TYPE_ID', 'BIGINT'),
    'phone_validation_rule' => env('PHONE_VALIDATION_RULE', 'min:8|max:11|regex:/^([0-9\s\-\+\(\)]*)$/'), // Phone validation rule
    'date_format' => [
        'date' => env('APP_DATE_FORMAT', 'Y-m-d'),
        'date_time' => env('APP_DATE_TIME_FORMAT', 'Y-m-d H:i:s')
    ],
    'theme_mode' => env('APP_THEME_MODE', 'light')
];
