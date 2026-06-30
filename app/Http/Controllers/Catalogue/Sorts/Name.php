<?php

namespace App\Http\Controllers\Catalogue\Sorts;

use Illuminate\Support\Collection;

class Name implements Sortable
{
    public function __invoke(Collection $items, string $direction = 'asc'): Collection
    {
        $method = $direction == 'asc' ? 'sortBy' : 'sortByDesc';
        return $items->$method('name', SORT_NATURAL);
    }
}
