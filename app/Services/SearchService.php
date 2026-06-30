<?php

namespace App\Services;

use App\Support\Searches\Parts\Categories;
use App\Support\Searches\Parts\InAmount;
use App\Support\Searches\Parts\OutOfAmount;

class SearchService
{
    protected $validKeywords = [];

    public function getValidKeywords(): array
    {
        return $this->validKeywords;
    }

    public function setValidKeywords(array $keywords): array
    {
        return $this->validKeywords = $keywords;
    }

    public function search(array $validated, array $keywords)
    {
        $this->setValidKeywords($keywords);
        $searchType = $validated['search_type'] ?? 'products';
        $results = $this->performInitialSearch($keywords, $searchType);

        return $results;
    }

    protected function performInitialSearch(array $keywords, string $searchType): array
    {
        /** Категории */
        $categories = Categories::get($keywords);
        $categories = $categories->take(6)->get();
        $categories = $categories->filter(fn($category): bool => ($validated['search_type'] ?? 'products') === 'products' ? !$category->is_spare : $category->is_spare);
        $categories = $categories->filter(fn($category): bool => !$category->parent_mutator->isHide() && !$category->parent_mutator->isWork());

        /** Товары в наличии */
        $itemsInAmount = InAmount::get($keywords);
        $itemsInAmountCount = $itemsInAmount->count();
        $itemsInAmount = $itemsInAmount->take(10)->get();

        /** Товары не в наличии */
        $itemsOutOfAmount = OutOfAmount::get($keywords);
        $itemsOutOfAmountCount = $itemsOutOfAmount->count();
        $itemsOutOfAmount = $itemsOutOfAmount->take(3)->get();

        return compact(
            'itemsInAmount',
            'itemsInAmountCount',
            'itemsOutOfAmount',
            'itemsOutOfAmountCount',
            'categories'
        );
    }
}
