<?php

namespace Kernery\Main\Listeners;

use Exception;
use Kernery\Main\Contracts\TableKeyType;
use Kernery\Main\Events\DeletedContentEvent;
use Kernery\Main\Facades\MainHelper;

class DeletedContentListener
{
    public function handle(DeletedContentEvent $event): void
    {
        if (! $event->data instanceof TableKeyType) {
            return;
        }

        try {
            do_action(ACTION_AFTER_DELETING_CONTENT, $event->screen, $event->request, $event->data);
        } catch (Exception $exception) {
            MainHelper::logError($exception);
        }
    }
}
