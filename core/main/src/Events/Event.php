<?php

namespace Kernery\Main\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Native\Mobile\Events\Concerns\BroadcastsGlobally;

abstract class Event implements BroadcastsGlobally
{
    use Dispatchable;
}
