<?php

namespace App\Http\Controllers\Catalogue\Queries;

use App\Enums\SegmentsNomenclature;
use App\Http\Controllers\Catalogue\Queries\Interfaces\Queryable;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Collection;

class Battery extends BasePromo implements Queryable
{
    public function itemsQuery(): Builder|Collection|Relation
    {
        $segment = SegmentsNomenclature::Battery->model();
        $items = $segment->items();
        $items = $this->query($items);
        
        return $items;
    }

    public function __invoke(Builder|Collection|Relation|null $builder = null): Collection|LengthAwarePaginator
    {
        $builder ??= $this->itemsQuery();
        $items = $builder->paginate(config('pagination.per_page'));
        $category = $this->category('Аккумуляторы и зарядные устройства', $items);

        return  collect([$category]);
    }
}