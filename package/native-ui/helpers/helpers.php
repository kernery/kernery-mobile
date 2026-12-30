<?php

if (! function_exists('ui_path')) {
    function ui_path(?string $path = null): string
    {
        return mobile_path('ui' . DIRECTORY_SEPARATOR . ltrim((string) $path, DIRECTORY_SEPARATOR));
    }
}
