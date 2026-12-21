<?php

namespace Kernery\Main\Facades;

use Illuminate\Support\Facades\Facade;
use Kernery\Main\Supports\Gravatar as Avatar;

class Gravatar extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return Avatar::class;
    }
}
