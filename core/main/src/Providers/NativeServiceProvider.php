<?php

namespace Kernery\Main\Providers;

use Kernery\Main\Supports\ServiceProvider as AppServiceProvider;

class NativeServiceProvider extends AppServiceProvider
{

    public function register(): void {}

    public function boot(): void {}

    public function plugins(): array
    {
        return [];
    }

}
