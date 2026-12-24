<?php

namespace Kernery\Main\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Kernery\Main\Enums\MainStatusEnum;

class AppQueryBuilder extends Builder
{
    protected function getBackslashByPdo(): string
    {
        if (DB::getDefaultConnection() === 'sqlite') {
            return '\\\\';
        }

        return '\\\\\\';
    }

    public function whereActive($column = 'status'): static
    {
        $this->where($column, MainStatusEnum::ACTIVE);

        return $this;
    }

    public function get($columns = ['*'])
    {
        $data = parent::get($columns);

        return apply_filters(MODEL_AFTER_EXECUTE_GET, $data, $this->getModel(), $columns);
    }
}
