<?php

namespace Kernery\Main\Listeners;

use Kernery\Main\Events\DeletedContentEvent;
use Kernery\Main\Facades\MainHelper;
use Throwable;

class DeletedContentListener
{
    public function handle(DeletedContentEvent $event): void
    {
        try {
            do_action(ACTION_AFTER_DELETING_CONTENT, $event->screen, $event->id, $event->deleted);
        } catch (Throwable $exception) {
            MainHelper::logError($exception);
        }
    }
}