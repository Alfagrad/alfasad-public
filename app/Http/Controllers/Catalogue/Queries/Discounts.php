<?php

namespace App\Http\Controllers\Catalogue\Queries;

use App\Enums\SelectionItemTypes;
use App\Http\Controllers\Catalogue\Queries\Filters\Filter;
use App\Http\Controllers\Catalogue\Queries\Interfaces\Queryable;
use App\Models\Category;
use App\Models\Discount;
use App\Models\Item;
use App\Models\Collections\Items;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Collection;

class Discounts extends BasePromo implements Queryable
{
    // public bool $loadMore = true;
    public $lazyOffset = 0;

    public function __construct(public ?int $id = null, $lazyOffset = 0)
    {
        $this->lazyOffset = $lazyOffset;
    }
    public function itemsQuery(): Builder|Collection|Relation
    {
        $discounts = Discount::available()->get();

        $uuids = $discounts
            ->map(
                fn(Discount $discount): Collection =>
                SelectionItemTypes::from($discount->selection_item_type)
                    ->items($discount)
                    ->get()
            )
            ->collapse()
            ->pluck('uuid')
            ->unique();

        return $this->query(Item::query())->whereIn('items.uuid', $uuids);
    }

    public function __invoke(Builder|Collection|Relation|null $builder = null): Collection|LengthAwarePaginator
    {
        $builder ??= $this->itemsQuery();

        $request = request();

        if ($request->has('filters')) {
            $builder = Filter::filter($builder, $request->filters);
            $this->lazyOffset = 0;
            $this->loadMore = false;
        }

        $allCategoryUuids = (clone $builder)
            ->reorder()
            ->select('category_uuid')
            ->distinct()
            ->pluck('category_uuid')
            ->toArray();

        if (empty($allCategoryUuids)) {
            return collect();
        }

        $request->has('filters')
            ? $categoriesUuids = $allCategoryUuids
            : $categoriesUuids = array_slice($allCategoryUuids, $this->lazyOffset, 3);

        $this->lazyOffset += \count($categoriesUuids);

        if (empty($categoriesUuids)) {
            return collect();
        }

        $categories = Category::whereIn('uuid', $categoriesUuids)
            ->with('parents')
            ->get()
            ->reject(fn($category) => $category->is_spare)
            ->filter(fn($category) => $category instanceof Category)
            ->values();

        $items = $builder
            ->whereIn('items.category_uuid', $categoriesUuids)
            ->get()
            ->groupBy('category_uuid');

        $categories = $categories->filter(fn($category) => !empty($items[$category->uuid] ?? []))->values();

        foreach ($categories as $category) {
            if ($category instanceof Category) {
                $categoryItems = $items->get($category->uuid, collect());
                $category->setRelation(
                    'items',
                    new Items($categoryItems)
                );
            }
        }

        return $categories;
    }

    public function count(): int
    {
        return $this->itemsQuery()->count();
    }
}
