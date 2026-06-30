<?php

namespace App\Support\Searches\Types;

use Illuminate\Contracts\Database\Eloquent\Builder;

class IsComponent implements Searchable
{
    public static function search(Builder $builder, array $keywords, bool $condition = false): Builder
    {
        $type = request()->get('type', 'product');

        $builder = match (true) {
            $type == 'product' => $builder->whereDoesntHavePivot('attributes', 'is_component'),
            $type == 'spare' => $builder->whereHasPivot('attributes', 'is_component'),
            default => $builder,
        };

        return $builder;
    }
}
