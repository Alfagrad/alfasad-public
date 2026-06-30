<?php

namespace App\Http\Controllers\Catalogue\Queries;

use App\Http\Controllers\Catalogue\Queries\Interfaces\Queryable;
use Illuminate\Support\Collection;
use App\Models\Characteristics\SinglePower as CharacteristicsSinglePower;
use App\Models\Item;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;

class SinglePower extends BasePromo implements Queryable
{

    public bool $singular = true;

    public function itemsQuery(): Builder|Collection|Relation
    {
        $items = app(CharacteristicsSinglePower::class)->query(Item::query());
        $items = $this->query($items);
        return $items;
    }

    public function __invoke(Builder|Collection|Relation|null $builder = null): Collection|LengthAwarePaginator
    {
        $builder ??= $this->itemsQuery();

        $items = $builder->paginate(config('pagination.per_page'));

        $category = $this->category('Инструмент с единым аккумулятором', $items);

        return  collect([$category]);
    }
}
