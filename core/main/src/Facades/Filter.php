<?php

namespace Kernery\Main\Facades;

use Illuminate\Support\Facades\Facade;

use Kernery\Main\Supports\Filter as ActionFilter;

class Filter extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return ActionFilter::class;
    }
}
