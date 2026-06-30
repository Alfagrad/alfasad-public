<?php

namespace App\Repositories;

use App\Enums\Categories;
use App\Models\Category;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class CategoryRepository extends BaseCacheRepository
{

    public static function consumables(): array
    {
        return cache()->remember('consumables', now()->addDay(), function (): array {
            return self::flatCategoriesWithChilds('669a763a-681c-11ea-a6af-005056a09eb1');
        });
    }

    public static function spares(): array
    {
        return cache()->remember('spares', now()->addDay(), function (): array {
            return self::flatCategoriesWithChilds([
                '60a20dc7-681c-11ea-a6af-005056a09eb1',
                'a5ce6cb5-6b98-11eb-a44d-005056a06ba2',
                'e78e9e6e-241b-11eb-9142-005056a06ba2',
            ]);
        });
    }

    public static function flatCategoriesWithChilds(array|string $uuids): array
    {
        $categories = Category::whereIn('categories.uuid', (array)$uuids)
            ->select('categories.uuid', 'c2.uuid as c2_uuid', 'c3.uuid as c3_uuid')
            ->leftJoin('categories as c2', 'c2.parent_uuid', '=', 'categories.uuid')
            ->leftJoin('categories as c3', 'c3.parent_uuid', '=', 'c2.uuid')
            ->get();
        $uuids = [];
        foreach ($categories as $category) {
            foreach ($category->toArray() as $field) {
                $uuids[] = $field;
            }
        }
        $uuids = array_values(array_unique(array_filter($uuids)));

        return $uuids;
    }

    public function all(): Collection
    {
        return $this->remember(fn() => $this->model->all()->keyBy('id_1c'));
    }

    public function catalogueIndex(?int $id1c): ?Category
    {
        return $this->model
            ->where('id_1c', $id1c)
            //            ->with('items')
            //            ->with([
            //                'descendants'=> fn($query) => $query->with('items')
            //            ])
            ->first();
    }

    /** Коллекция */
    public function itemsCount(array|Collection $uuids, ?callable $itemsBuilder = null, array|string $select = ['uuid', 'name', 'default_sort']): Collection
    {
        $itemsBuilder = $itemsBuilder ?? fn(Builder $q): Builder => $q; // closure для добавления условий к подзапросу для подсчета товаров
        return Category::whereIn('uuid', $uuids)
            ->select($select)
            ->orderByArray('uuid', $uuids)
            ->withCount(['items' => fn(Builder $q): Builder => $itemsBuilder($q)->available()])
            ->orderBy('default_sort')
            ->get();
    }

    public function getWithChilds(Category $category): Collection
    {
        $categories = collect([$category]);
        $uuids = [$category->uuid];
        while (count($uuids) > 0) {
            $newCategories = $this->all()->whereIn('parent_uuid', $uuids);
            $uuids = $newCategories->pluck('uuid');
            $categories = $categories->merge($newCategories);
        }
        return $categories;
    }

    public function leftMenu(): Collection
    {
        if (profile()->role->isService()) {
            $this->key .= '_service_left_menu';

            return $this->remember(
                fn () => Category::whereNull('parent_uuid')
                    ->notHidden()
                    ->withChildren(true)
                    ->orderBy('default_sort')
                    ->get(),
            );
        }

        $this->key .= '_client_left_menu';

        return $this->remember(
            fn () => Category::whereNull('parent_uuid')
                ->whereNotIn('uuid', [Categories::Works->value])
                ->notHidden()
                ->withChildren(true)
                ->orderBy('default_sort')
                ->get(),
        );
    }
}
