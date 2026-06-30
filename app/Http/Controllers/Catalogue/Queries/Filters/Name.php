<?php

namespace App\Http\Controllers\Catalogue\Queries\Filters;

use Illuminate\Contracts\Database\Eloquent\Builder;

class Name extends Filter implements Filterable
{
    public function __invoke(Builder $builder, string $name): Builder
    {
        // return function ($builder) use ($name) {
        return $builder->where('items.name', 'like', "%{$name}%");
        // };
    }
}
