<?php

namespace Kernery\Main\Facades;

use Illuminate\Support\Facades\Facade;
use Kernery\Main\Supports\MacroableModels as ModelsSupport;

class MacroableModels extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return ModelsSupport::class;
    }
}
