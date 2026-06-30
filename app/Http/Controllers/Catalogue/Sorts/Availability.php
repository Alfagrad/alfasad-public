<?php

namespace App\Http\Controllers\Catalogue\Sorts;

use Illuminate\Support\Collection;

class Availability implements Sortable
{

    public function __invoke(Collection $items, string $direction = 'asc'): Collection
    {
        return $items->sortByAmount();
    }
}
