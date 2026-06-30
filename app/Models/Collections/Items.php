<?php

namespace App\Models\Collections;

use App\Models\Item;
use App\Models\Mutators\Item\Handlers\IsLiquidation;
use Closure;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

class Items extends Collection
{

    public function sortByAmount(): Collection
    {
        return $this->sortBy([
            fn(Item $a, Item $b) => $a->category_default_sort <=> $b->category_default_sort,
            fn(Item $a, Item $b) => $b->segment->isLiquidation() <=> $a->segment->isLiquidation(),
            fn(Item $a, Item $b) => $a->amount->sort() <=> $b->amount->sort(),
            fn(Item $a, Item $b) => $a->name <=> $b->name
        ]);
    }

    public function sortByHandler(null|Request|string $sort = null): Collection
    {
        $default = 'availability-asc';
        $sort = match (true) {
            !$sort => $default,
            is_string($sort) => $sort,
            default => !empty($sort->get('sort')) ? $sort->get('sort') : $default,
        };
        list($class, $direction) = explode('-', $sort);
        $class = sprintf('App\Http\Controllers\Catalogue\Sorts\%s', ucfirst($class));
        if (!class_exists($class)) {
            return $this;
        }
        return app()->make($class)($this, $direction);
    }

    /** Коллекция товаров для корзины [uuid => ['count' => count + counts]] */
    public function mapToCartPivot(array $counts = []): Collection
    {
        return new Items($this->mapWithKeys(fn(Item $item): array => [$item->uuid => ['count' => $item->pivot->count + ($counts[$item->uuid] ?? 0)]]));
    }
}
