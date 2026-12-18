<?php

namespace Kernery\Main\Listeners;

use Throwable;
use Kernery\Main\Events\CreatedContentEvent;
use Kernery\Main\Facades\MainHelper;

class CreatedContentListener
{
    public function handle(CreatedContentEvent $event): void
    {
        try {
            do_action(
                ACTION_AFTER_CREATING_CONTENT,
                $event->screen,
                $event->data   // now an array; update hooks to expect that
            );
        } catch (Throwable $exception) {
            MainHelper::logError($exception);
        }
    }
}