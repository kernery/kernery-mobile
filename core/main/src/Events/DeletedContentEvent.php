<?php

namespace Kernery\Main\Events;

use Kernery\Main\Events\Event;

class DeletedContentEvent extends Event
{
    public function __construct(
        public string $screen,
        public ?int $id = null,
        public bool $deleted = false,
    ) {}
}
