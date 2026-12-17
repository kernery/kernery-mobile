<?php

namespace Kernery\Main\Helpers;

use Closure;
use Illuminate\Routing\RouteRegistrar;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

class MiscHelper
{
    public function registerRoutes(
        Closure | callable $closure,
        array $middleware = ['web', 'core']
    ): RouteRegistrar {
        return Route::middleware($middleware)->group(fn() => $closure());
    }

    public function themeMode(): string
    {
        $default = 'light';

        $mode = 'dark';

        if (! Auth::check() || ! config('core.main.general.theme_mode', $mode)) {
            return $default;
        }

        return config('core.main.general.theme_mode');
    }

    public function getLocale(): string
    {
        $generalLocale = config('core.main.general.locale');

        return $this->$generalLocale;
    }
}
