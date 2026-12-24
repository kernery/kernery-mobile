<?php

namespace Kernery\Main\Listeners;

use Kernery\Main\Events\UpdatedContentEvent;
use Kernery\Main\Facades\MainHelper;
use Throwable;

class UpdatedContentListener
{
    public function handle(UpdatedContentEvent $event): void
    {
        try {
            do_action(ACTION_AFTER_UPDATING_CONTENT, $event->screen, $event->data, $event->id);
        } catch (Throwable $exception) {
            MainHelper::logError($exception);
        }
    }
}