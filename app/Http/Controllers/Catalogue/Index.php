<?php

namespace App\Http\Controllers\Catalogue;

use App\Enums\Promo;
use App\Http\Controllers\Catalogue\Queries\Catalogue;
use App\Http\Controllers\Catalogue\Queries\Filters\Filter;
use App\Http\Controllers\Catalogue\Queries\SpareParts;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\FlashWindow;
use App\Repositories\CategoryRepository;
use App\Repositories\ItemRepository;
use App\Services\CatalogueService;
use App\Services\ProductGroupingService;
use App\Support\Sorts\Sort;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class Index extends Controller
{

    public function __invoke(Request $request, CategoryRepository $categoryRepository, ?string $idOrPromo = null, int $lazyOffset = 0, ?int $id = null)
    {
        $data['initialLazyOffset'] = $lazyOffset;

        $idOrPromo ??= session()->get('last_category', 7024);

        $category = null;
        $promo = null;
        $handler = match (true) {
            (bool) ($promo = Promo::tryFrom($idOrPromo)) => app($promo->handler(), array_merge(compact('lazyOffset'), ['id' => $request->id])),
            ($category = $this->find(app(CategoryRepository::class)->leftMenu(), $idOrPromo))->exists => app()->makeWith(Catalogue::class, compact('category', 'lazyOffset')),
            default => abort(404)
        };

        $data['categoriesForToggle'] = $category ? CatalogueService::getDescendantsList($category) : ($handler?->categories ?? []);
        $data['route'] = match (true) {
            (bool) $promo => route($promo->route(), [$idOrPromo => $idOrPromo, 'lazyOffset' => $lazyOffset]),
            default => route('catalogue.index')
        };

        session()->put('last_category', $idOrPromo);

        $query = $handler->itemsQuery();

        /** Сортировка */
        $query = Sort::sort($query, $request->sort);

        /** Фильтрация */
        if ($request->has('filters')) {
            $query = Filter::filter($query, $request->filters);
        }

        $categories = $handler($query);

        foreach ($categories as $category) {
            $relation = $category->getRelation('items');
            $prepareItems = match (true) {
                $relation instanceof LengthAwarePaginator => $relation->setCollection(ItemRepository::clarificationPriceGroups($relation->getCollection())),
                default => ItemRepository::clarificationPriceGroups($relation)
            };
            $category->setRelation('items', $prepareItems);
        }

        $data['agreement'] = profile()->agreement()->first();

        $data['categories'] = $categories;
        $data['singular'] = $handler->singular ?? false;
        $data['autoclosed'] = $handler->autoclosed ?? false;

        $data['flash_window'] = FlashWindow::where('is_active', true)->get();

        if ($handler->loadMore ?? true) {
            $data['href'] = match (true) {
                $promo && $id => null,
                $categories instanceof LengthAwarePaginator => $categories->appends($request->query())->nextPageUrl(),
                $categories->first()?->items instanceof LengthAwarePaginator => $categories->first()?->items->appends($request->query())->nextPageUrl(),
                default => route('catalogue.index', [$idOrPromo, $handler->lazyOffset ?? 0])
            };
        }

        if (!$request->ajax()) {
            $data['category'] = $category;

            return view('catalogue.index')->with($data);
        }

        return view('components.catalogue.items.catalogue')->with($data);
    }

    private function find(Collection $categories, string $id): Category
    {
        foreach ($categories as $category) {
            if ($category->exists && $category->id_1c == $id) {
                return $category;
            }

            if ($category->childs->isNotEmpty()) {
                $found = $this->find($category->childs, $id);
                if ($found && $found->exists) {
                    return $found;
                }
            }
        }

        return new Category;
    }

    public function spareParts(Request $request, int $lazyOffset = 0, ?int $id = null): Factory|View|string
    {
        $handler = app(SpareParts::class, array_merge(compact('lazyOffset'), ['id' => $request->id]));
        $items = null;

        $sparePartsNomenclatureTypes = $handler->getSparePartsSegmentNomenclatureTypes();
        $sparePartsProductTypes = $handler->getSparePartsProductTypes();

        if (!$request->ajax()) {
            $data['categories'] = app(CategoryRepository::class)->spares();
            $data['sparePartsNomenclatureTypes'] = $sparePartsNomenclatureTypes;
            $data['sparePartsProductTypes'] = $sparePartsProductTypes;

            return view('catalogue.spare_parts', array_merge($data, [
                'singular' => true,
            ]));
        }

        $query = $handler->itemsQuery();

        /** Сортировка */
        $query = Sort::sort($query, $request->sort);

        /** Фильтрация */
        if ($request->has('filters')) {
            $query = Filter::filter($query, $request->filters);
        }

        $categories = $handler($query);

        foreach ($categories as $category) {
            $relation = $category->getRelation('items');
            $prepareItems = match (true) {
                $relation instanceof LengthAwarePaginator => $relation->setCollection(ItemRepository::clarificationPriceGroups($relation->getCollection())),
                default => ItemRepository::clarificationPriceGroups($relation)
            };
            $category->setRelation('items', $prepareItems);
            $items = $prepareItems;
        }
        $data['agreement'] = profile()->agreement()->first();

        $data['categories'] = $categories;
        $data['singular'] = $handler->singular ?? false;
        $data['autoclosed'] = $handler->autoclosed ?? false;

        $data['flash_window'] = FlashWindow::where('is_active', true)->get();

        if ($handler->loadMore ?? true) {
            $data['href'] = match (true) {
                $id => null,
                $categories instanceof LengthAwarePaginator => $categories->appends($request->query())->nextPageUrl(),
                $categories->first()?->items instanceof LengthAwarePaginator => $categories->first()?->items->appends($request->query())->nextPageUrl(),
            };
        }

        $data['items'] = $items;

        if ($request->ajax()) {
            return view('components.catalogue.items.catalogue', $data)->render();
        }
    }

    public function sparePartsSchemes(ProductGroupingService $productGroupingService): View
    {
        $handler = app(SpareParts::class);
        $data['sparePartsProductTypes'] = $productGroupingService->groupByProductType($handler->getSparePartsProductTypes());

        return view('catalogue.spare_parts_schemes', array_merge($data, [
            'singular' => true,
        ]));
    }
}
