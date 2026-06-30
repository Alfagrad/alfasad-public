<?php

namespace App\Http\Controllers\Catalogue\Queries\Interfaces;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Collection;

interface Queryable
{
    public function itemsQuery(): Builder|Collection|Relation;

    public function __invoke(Builder|Collection|Relation|null $builder = null): Collection|LengthAwarePaginator;
}
