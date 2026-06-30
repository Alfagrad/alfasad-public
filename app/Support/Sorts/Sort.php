<?php

namespace App\Support\Sorts;

use App\Enums\Sorts;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Collection;

abstract class Sort
{
    protected function inverDirection(string $direction): string
    {
        return $direction === 'asc' ? 'desc' : 'asc';
    }

    public static function sort(Builder $builder, ?string $sort = 'availability-asc'): Builder
    {
        $sort = Sorts::make($sort);
        $builder = $sort->instance()->__invoke($builder, $sort->direction());
        return $builder;
    }

    protected function make(Builder|Collection $data, string $field, string $direction): Builder|Collection
    {
        $data =  match (true) {
            $data instanceof Builder => $data->orderByRaw($field . ' ' . $direction),
            $data->first() instanceof Relation => $data->map->orderBy($field, $direction),
            $direction === 'desc' => $data->sortByDesc($field),
            $direction === 'asc' => $data->sortBy($field),
            default => $data
        };
        return $data;
    }
}
