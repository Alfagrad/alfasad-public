<?php

namespace App\Http\Controllers\Catalogue\Queries\Filters;

use Illuminate\Contracts\Database\Eloquent\Builder;

interface Filterable
{
    public function __invoke(Builder $builder, string $name): Builder;
}
