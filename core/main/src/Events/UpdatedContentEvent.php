<?php

namespace Kernery\Main\Events;

use Illuminate\Database\Eloquent\Model;
use Kernery\Main\Events\Event;

class UpdatedContentEvent extends Event
{
    public string $screen;

    public function __construct(
        string | Model $screen,
        public ?int $id = null,
        public array $data = [],
    ) {
        $this->screen = $screen instanceof Model ? $screen->getTable() : $screen;
    }
}
