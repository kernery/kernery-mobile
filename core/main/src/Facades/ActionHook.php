<?php

namespace Kernery\Main\Facades;

use Illuminate\Support\Facades\Facade;
use Kernery\Main\Supports\ActionHook as HookAction;

class ActionHook extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return HookAction::class;
    }
}
