<?php

namespace App\Http\Controllers\Search;

use App\Enums\Searches;
use App\Http\Requests\SearchRequest;
use App\Repositories\ItemRepository;
use App\Support\Searches\Parts\PageItems;
use Illuminate\View\View;

class Page extends Base
{

    public function __invoke(SearchRequest $request): string|View
    {
        $validated = $request->validated();
        $keywords = $this->keywords($validated['keywords']);

        /** Товары */
        $items = PageItems::get($keywords);

        /** @var \Illuminate\Pagination\LengthAwarePaginator $items */
        $items = $items->simplePaginate(config('pagination.per_page'))->appends($request->query());
        $prepareItems = $items->getCollection();
        $prepareItems = ItemRepository::clarificationPriceGroups($prepareItems);
        $items = $items->setCollection($prepareItems);
        $search = Searches::fromRequest($request);
        $category = sprintf('Результат поиска «%s» в разделе «%s»', $validated['keywords'] ?? '', $search->title());

        /** Сохраняем последний товар предыдущего запроса для проверки в представлении и отображения новой подкатегории(уценка, нет в наличии ...) */
        $last = $items->last();
        if (($validated['page'] ?? 1) <= 1) {
            /** Первая страница */
            session()->put('lastLazyItemCurrentQuery', $last);
            session()->forget('lastLazyItemPreviousQuery');
        } else {
            /** Последующие страницы */
            session()->put('lastLazyItemPreviousQuery', session('lastLazyItemCurrentQuery'));
            session()->put('lastLazyItemCurrentQuery', $last);
        }

        return $request->ajax()
            ? view('search.page', compact('items', 'category'))
            : view('catalogue.search', compact('items', 'category'));
    }
}
