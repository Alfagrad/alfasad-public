<?php

namespace App\Http\Controllers\Catalogue\Queries\Sorts;

use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Collection;

abstract class Sort
{
    protected function inverDirection(string $direction): string
    {
        return $direction === 'asc' ? 'desc' : 'asc';
    }

    protected function sort(Builder|Collection $data, string $field, string $direction): Builder|Collection
    {
        $sort = sprintf('LENGTH(%s) %s, %s %s', $field, $direction, $field, $direction);
        $data =  match (true) {
            $data instanceof Builder => $data->orderByRaw($sort),
            $data->first() instanceof Relation => $data->map->orderByRaw($sort),
            $direction === 'desc' => $data->sortByDesc($field),
            $direction === 'asc' => $data->sortBy($field),
            default => $data
        };
        // $data =  match (true) {
        //     $data instanceof Builder => $data->orderBy($field, $direction),
        //     $data->first() instanceof Relation => $data->map->orderBy($field, $direction),
        //     $direction === 'desc' => $data->sortByDesc($field),
        //     $direction === 'asc' => $data->sortBy($field),
        //     default => $data
        // };
        return $data;
    }
}
