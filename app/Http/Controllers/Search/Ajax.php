<?php

namespace App\Http\Controllers\Search;

use App\Http\Requests\SearchRequest;
use App\Services\SearchService;
use Illuminate\View\View;

class Ajax extends Base
{
    private SearchService $searchService;

    public function __construct(SearchService $searchService)
    {
        $this->searchService = $searchService;
    }

    public function __invoke(SearchRequest $request): string|View
    {
        $validated = $request->validated();
        $initialKeywords = $this->keywords($validated['keywords']);

        $results = $this->searchService->search($validated, $initialKeywords);
        $keywords = $this->searchService->getValidKeywords();

        extract($results);
        
        /** Ссылка кнопки посмотреть все */
        $watchAllLink = null;
        if ($itemsInAmount->count() > 0 || $itemsOutOfAmount->count() > 0) {
            $query = request()->query();
            $query['keywords'] = implode(' ', $keywords);
            $watchAllLink = route('search.page', $query);
        }

        return view('search.ajax', compact(
            'itemsInAmount',
            'itemsInAmountCount',
            'itemsOutOfAmount',
            'itemsOutOfAmountCount',
            'categories',
            'keywords',
            'watchAllLink'
        ))->render();
    }
}
