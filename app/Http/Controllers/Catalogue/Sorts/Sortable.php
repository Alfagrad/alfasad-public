<?php

namespace App\Http\Controllers\Catalogue\Sorts;

use Illuminate\Support\Collection;

interface Sortable
{
    public function __invoke(Collection $items, string $direction = 'asc'): Collection;
}
