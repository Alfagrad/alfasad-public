<?php

namespace App\Http\Controllers\Catalogue\Queries;

use App\Enums\SegmentsNomenclature;
use App\Http\Controllers\Catalogue\Queries\Interfaces\Queryable;
use App\Http\Controllers\Catalogue\Queries\Traits\CanCalculateCount;
use App\Models\Category;
use App\Models\Collections\Items;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class Liquidation extends BasePromo implements Queryable
{

    use CanCalculateCount;

    public ?Collection $categories = null;

    public function __construct(public ?int $id = null, public $lazyOffset = 0)
    {
        $this->categories =  Category::select('id_1c', 'uuid', 'parent_uuid', 'name', 'default_sort')
            ->when($this->id, fn(Builder $q): Builder => $q->where('id_1c', $this->id))
            ->whereHas(
                'items.segments',
                fn(Builder $q): Builder => $q->where('segment_nomenclatures.uuid', SegmentsNomenclature::Liquidation->value)
            )
            ->get()
            ->keyBy('name');
    }

    public function itemsQuery(): Builder|Relation
    {
        $segment = SegmentsNomenclature::Liquidation->model();
        $items = $segment->items();
        $items = $this->query($items);

        return $items;
    }

    public function __invoke(Builder|Collection|Relation|null $builder = null): Collection|LengthAwarePaginator
    {
        $builder ??= $this->itemsQuery();
        /** Категории товаров в сегменте ликвидации */
        $categories = $this->categories;

        $uuids = $this->calculateCount($categories->pluck('uuid'), fn(Builder $q): Builder => $q->whereHasSegment(SegmentsNomenclature::Liquidation->value), 15);

        $this->lazyOffset += count($uuids);

        $items = $builder
            ->whereIn('items.category_uuid', $uuids)
            ->whereHasSegment(SegmentsNomenclature::Liquidation->value)
            ->get()
            ->groupBy('category_uuid');

        $categories = $categories->whereIn('uuid', $uuids);
        $categories->transform(fn(Category $category): Category => $category->setRelation('items', $items->get($category->uuid, collect())));
        $categories = $categories->map(fn(Category $category): Category => $category->setRelation('items', new Items($category->items)));

        return $categories;
    }
}
