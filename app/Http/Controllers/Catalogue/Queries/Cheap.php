<?php

namespace App\Http\Controllers\Catalogue\Queries;

use App\Enums\Quality;
use App\Http\Controllers\Catalogue\Queries\Interfaces\Queryable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class Cheap extends BasePromo implements Queryable
{

    public bool $singular = true;

    public function itemsQuery(): Builder|Relation
    {
        $items = $this->query()
            ->whereHasPivot('attributes', 'quality', Quality::Cheap->value)
            ->availableAmount();
        return $items;
    }

    public function __invoke(Builder|Collection|Relation|null $builder = null): Collection|LengthAwarePaginator
    {
        $builder ??= $this->itemsQuery();
        $items = $builder->paginate(config('pagination.per_page'));

        $category = $this->category('Уцененные товары', $items);

        return  collect([$category]);
    }
}
