<?php

namespace App\Http\Controllers\Catalogue\Queries;

use App\Http\Controllers\Catalogue\Queries\Interfaces\Queryable;
use App\Http\Controllers\Catalogue\Queries\Traits\CanCalculateCount;
use App\Models\Category;
use App\Models\Collections\Items;
use App\Models\Item;
use App\Repositories\CategoryRepository;
use App\Repositories\ItemRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class Catalogue implements Queryable
{

    use CanCalculateCount;
    public $loadMore = false;

    public function __construct(private Category $category, public $lazyOffset = 0) {}

    public function itemsQuery(): Builder|Collection|Relation
    {

        return app(ItemRepository::class)->catalogue(Item::query());
    }

    public function __invoke(Builder|Collection|Relation|null $builder = null): Collection|LengthAwarePaginator
    {
        $builder ??= $this->itemsQuery();

        $categories = $this->category->flattenChilds();

        $uuids = $this->calculateCount($categories->pluck('uuid'));

        $this->lazyOffset += count($uuids);

        if ($this->lazyOffset < count($categories->pluck('uuid'))) {
            $this->loadMore = true;
        }

        $items = $builder->whereIn('category_uuid', $uuids)->get()->groupBy('category_uuid');

        $categories = $categories->whereIn('uuid', $uuids);
        $categories->transform(fn(Category $category): Category => $category->setRelation('items', $items->get($category->uuid, collect())));
        $categories = $categories->map(fn(Category $category): Category => $category->setRelation('items', new Items($category->items)));

        return $categories;
    }
}
