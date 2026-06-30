<?php

namespace App\Support\Builders;

use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Query\JoinClause;

class ItemServiceBuilder
{
    public static function build(Builder $builder): Builder
    {
        $builder
            ->leftJoin(
                'amount_item as amount',
                fn(JoinClause $join): JoinClause =>
                $join->on('amount.item_uuid', '=', 'items.uuid')->where('amount.amount_id', '=', 1)
            )
            ->leftJoin(
                'amount_item as expected',
                fn(JoinClause $join): JoinClause =>
                $join->on('expected.item_uuid', '=', 'items.uuid')->where('expected.amount_id', '=', 4)
            )
            ->leftJoin(
                'amount_item as expected_date',
                fn(JoinClause $join): JoinClause =>
                $join->on('expected_date.item_uuid', '=', 'items.uuid')->where('expected_date.amount_id', '=', 5)
            )
            ->leftJoin(
                'attribute_item as quality',
                fn(JoinClause $join): JoinClause =>
                $join->on('quality.item_uuid', '=', 'items.uuid')->where('quality.attribute_id', '=', 13)
            );

        return $builder;
    }
}
