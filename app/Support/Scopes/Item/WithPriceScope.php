<?php

namespace App\Support\Scopes\Item;

use App\Support\Scopes\Scopable;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Query\JoinClause;

class WithPriceScope implements Scopable
{
    public function __construct(
        private readonly string $alias,
        private readonly string $priceTypeUuid,
    ) {}

    public function __invoke(Builder $query): Builder
    {
        $query->leftJoin(
            'item_price_type as ' . $this->alias,
            fn(JoinClause $join): JoinClause =>
            $join->on($this->alias . '.item_uuid', '=', 'items.uuid')
                ->where($this->alias . '.price_type_uuid', '=', $this->priceTypeUuid)
        );

        $query->addSelect($this->alias . '.value as ' . $this->alias);

        if (count($query->getQuery()->groups ?? []) > 0) {
            $query->groupBy($this->alias);
        }

        return $query;
    }
}
