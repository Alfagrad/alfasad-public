<?php

namespace App\Http\Controllers\Catalogue\Queries;

use App\Enums\SegmentsNomenclature;
use App\Http\Controllers\Catalogue\Queries\Interfaces\Queryable;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Collection;

class HDLine extends BasePromo implements Queryable
{

    public function itemsQuery(): Builder|Collection|Relation
    {
        $segment = SegmentsNomenclature::HDLine->model();
        $items = $segment->items();
        $items = $this->query($items);
        return $items;
    }

    public function __invoke(Builder|Collection|Relation|null $builder = null): Collection|LengthAwarePaginator
    {
        $builder ??= $this->itemsQuery();
        // $segment = SegmentsNomenclature::HDLine->model();
        // $items = $segment->items();
        // $items = $this->query($items);
        $items = $builder->get();

        $category = $this->category('HD Line', $items);

        return  collect([$category]);
    }
}
