<?php

namespace App\Http\Controllers\Catalogue\Queries;

use App\Models\Category;
use App\Models\Item;
use App\Repositories\AgreementRepository;
use Illuminate\Support\Collection;
use App\Models\Collections\Items;
use App\Repositories\ItemRepository;
use App\Http\Controllers\Catalogue\Queries\Traits\CanCalculateCount;

class CatalogueQuery 
{
    use CanCalculateCount;

    protected int $lazyOffset = 0;

    public function run(string $categoryId1c, int $lazyOffset = 0): array
    {
        $this->lazyOffset = $lazyOffset;
        $getNextProducts = false;

        //при повторной загрузке должна передаваться изначальная категория
        $currentCategory = Category::query()
            ->where('id_1c', '=', $categoryId1c)
            ->first();

        if (!$currentCategory) {
            abort(404);
        }

        $allCategories = $currentCategory->flattenChilds()->values();

        $uuids = $this->calculateCount($allCategories->pluck('uuid'));
        logger($uuids);
        
        $builder = app(ItemRepository::class)->catalogue(Item::query());
        
        $items = $builder
            ->whereIn('category_uuid', $uuids)
            ->get()
            ->groupBy('category_uuid');
        
        $categories = $allCategories->whereIn('uuid', $uuids);

        $categories->transform(fn(Category $category): Category =>
            $category->setRelation('items', $items->get($category->uuid, collect()))
        );

        $categories = $categories->map(fn(Category $category): Category => 
            $category->setRelation('items', new Items($category->items))
        );

        $this->lazyOffset = $this->lazyOffset += count($uuids);

        if ($this->lazyOffset < count($allCategories->pluck('uuid'))) {
            $getNextProducts = true;
        }

        return [
            'category' => $currentCategory,
            'categories' => $categories,
            'lazyOffset' => $this->lazyOffset,
            'getNextProducts' => $getNextProducts,
        ];
    }
}