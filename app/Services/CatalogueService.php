<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Support\Collection;

class CatalogueService
{
    public static function getDescendantsList(Category $category, $includeEmpty = false): Collection
    {
        return cache()->remember(
            "catalogue_descendants_{$category->uuid}_" . ($includeEmpty ? '1' : '0'),
            now()->addMinutes(5),
            fn() => self::buildDescendantsList($category, $includeEmpty)
        );
    }

    private static function buildDescendantsList(Category $category, $includeEmpty): Collection
    {
        $categories = Category::notHidden()
            ->orderBy('default_sort')
            ->get()
            ->groupBy('parent_uuid');

        $list = self::flattenTree($category, $categories);

        if ($includeEmpty) {
            return $list;
        }

        $categoryUuids = Item::available()
            ->distinct()
            ->whereNotNull('category_uuid')
            ->pluck('category_uuid')
            ->values()
            ->flip();

        $categoriesWithItems = self::filterCategories($list, $categories, $categoryUuids);

        return $list->filter(fn ($category) => $categoriesWithItems->has($category->uuid))->values();
    }

    private static function flattenTree(Category $parent, Collection $categories): Collection
    {
        $list = collect();
        $stack = collect([$parent]);

        while ($stack->isNotEmpty()) {
            $category = $stack->pop();

            $list->push($category);

            if (! $categories->has($category->uuid)) {
                continue;
            }

            $categories[$category->uuid]
                ->reverse()
                ->each(fn ($category) => $stack->push($category));
        }

        return $list;
    }

    private static function filterCategories(
        Collection $list,
        Collection $categories,
        Collection $categoryUuids
    ): Collection {
        $result = collect();

        foreach ($list->reverse() as $category) {
            if ($categoryUuids->has($category->uuid)) {
                $result->put($category->uuid, true);
                continue;
            }

            if (
                $categories->has($category->uuid) &&
                $categories[$category->uuid]->some(fn ($child) => $result->has($child->uuid))
            ) {
                $result->put($category->uuid, true);
            }
        }

        return $result;
    }
}
