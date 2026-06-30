<?php

namespace App\Http\Controllers\Catalogue\Queries;

use App\Models\Category;
use App\Models\Item;
use App\Repositories\ItemRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

abstract class BasePromo
{

    public function query(null|Builder|Relation $builder = null): Builder|Relation
    {
        $builder ??= Item::query();

        return app(ItemRepository::class)->catalogue($builder);
    }

    public function category(string $name, Collection|LengthAwarePaginator $items): Category
    {
        $category = new Category;
        $category->name = $name;
        $category->setRelation('items', $items);

        return $category;
    }

    public function count(): int
    {
        return $this->itemsQuery()->count();
    }
}
