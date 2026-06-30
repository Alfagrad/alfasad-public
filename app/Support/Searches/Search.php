<?php

namespace App\Support\Searches;

use \Illuminate\Database\Eloquent\Builder;

abstract class Search
{
    public static function apply(Builder $builder, array $searches, array $keywords): Builder
    {
        $builder->where(function (Builder $builder) use ($searches, $keywords) {
            foreach ($searches as $search) {
                $builder = $search::search($builder, $keywords);
            }
        });

        return $builder;
    }
}
