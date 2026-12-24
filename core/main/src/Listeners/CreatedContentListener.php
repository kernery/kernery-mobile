<?php

namespace Kernery\Main\Listeners;

use Kernery\Main\Events\CreatedContentEvent;
use Kernery\Main\Facades\MainHelper;
use Throwable;

class CreatedContentListener
{
    public function handle(CreatedContentEvent $event): void
    {
        try {
            do_action(ACTION_AFTER_CREATING_CONTENT, $event->screen, $event->data, $event->id);
        } catch (Throwable $exception) {
            MainHelper::logError($exception);
        }
    }
}