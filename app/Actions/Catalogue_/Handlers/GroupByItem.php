<?php

namespace App\Actions\Catalogue\Handlers;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;

class GroupByItem
{
    /** Получает и группирует по УУИДУ товара */
    public function __invoke(Builder $builder): Collection
    {
        return $builder->get()->groupBy('item_uuid');
    }
}
