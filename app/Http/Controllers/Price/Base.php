<?php

namespace App\Http\Controllers\Price;

use App\Models\Item;
use App\Repositories\ItemRepository;
use Generator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class Base
{

    protected function items(array|null $uuids = null): Generator|Collection
    {
        $query = Item::query()
            ->having('amount', '>=', $this->minAmount ?? 1)
            ->when($uuids, fn(Builder $query): Builder => $query->whereIn('category_uuid', $uuids))
            ->when(!$uuids, fn(Builder $query): Builder => $query->whereHas('category', fn(Builder $query): Builder => $query->select(['uuid'])->notHidden()));

        $query = ItemRepository::price($query);
        $query = $this->query($query);

        $items = $query->get();
        $items = ItemRepository::clarificationPriceGroups($items);

        foreach ($items as $item) {
            yield $item;
        }
    }

    protected function query(Builder $builder): Builder
    {
        return $builder;
    }
}
