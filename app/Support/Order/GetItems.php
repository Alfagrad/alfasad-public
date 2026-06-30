<?php

namespace App\Support\Order;

use App\Repositories\ItemRepository;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class GetItems implements Orderable
{
    public static function commit(Builder $items): Collection
    {
        $items = $items->select('*')->withCataloguePrices()->get();
        $items = ItemRepository::clarificationPriceGroups($items);
        return $items;
    }
}
