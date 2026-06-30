<?php

namespace App\Support\Searches\Types;

use Illuminate\Contracts\Database\Eloquent\Builder;

class Code implements Searchable
{
    public static function search(Builder $builder, array $keywords): Builder
    {
        if (count($keywords) === 1 && is_numeric($keywords[0])) {
            $builder->orWhere($builder->getModel()->getTable() . '.id_1c', $keywords[0]);
        }
        return $builder;
    }
}
