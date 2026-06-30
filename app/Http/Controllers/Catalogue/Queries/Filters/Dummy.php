<?php

namespace App\Http\Controllers\Catalogue\Queries\Filters;

use Illuminate\Contracts\Database\Eloquent\Builder;

class Dummy extends Filter implements Filterable
{
    public function __invoke(Builder $builder, string $name): Builder
    {
        return $builder;
    }
}
