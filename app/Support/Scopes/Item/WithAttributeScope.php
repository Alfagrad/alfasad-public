<?php

namespace App\Support\Scopes\Item;

use App\Support\Scopes\Scopable;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Query\JoinClause;

class WithAttributeScope implements Scopable
{
    public function __construct(
        private readonly string $alias,
        private readonly int $attributeId,
    ) {}

    public function __invoke(Builder $query): Builder
    {
        $query->leftJoin(
            'attribute_item as ' . $this->alias,
            fn(JoinClause $join): JoinClause =>
            $join->on($this->alias . '.item_uuid', '=', 'items.uuid')
                ->where($this->alias . '.attribute_id', '=', $this->attributeId)
        );
        $query->addSelect($this->alias . '.value as ' . $this->alias);
        return $query;
    }
}
