<?php

namespace App\Http\Controllers\Catalogue\Queries\Sorts;

use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

interface Sortable
{
    public function __invoke(Builder|Collection $data, string $direction): Builder|Collection;
}
