<?php

namespace App\Http\Controllers\Catalogue\Sorts;

use App\Models\Item;
use Illuminate\Support\Collection;

class Price implements Sortable
{

    public function __invoke(Collection $items, string $direction = 'asc'): Collection
    {
        $sort = $direction == 'asc'
            ? fn(Item $a, Item $b): int => $a->price->opt() <=> $b->price->opt()
            : fn(Item $a, Item $b): int  => $b->price->opt() <=> $a->price->opt();
        return $items->sortBy([
            fn(Item $a, Item $b) => $sort($a, $b)
        ]);
    }
}
