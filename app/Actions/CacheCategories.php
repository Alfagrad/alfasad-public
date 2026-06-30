<?php

namespace App\Actions;

use App\Models\Category;
use Illuminate\Support\Collection;

class CacheCategories
{

    private string $key = 'categories';

    public function __invoke(): Collection
    {

        if(!cache()->has($this->key)) {
            cache()->forever($this->key, $this->get());
        }

        return cache($this->key);

    }

    public function forget(): bool
    {
        return cache()->forget($this->key);
    }

    private function get(): Collection
    {
        return app(Category::class)
            ->whereNull('parent_uuid')
            ->get()
            ->map(
                fn(Category $category) => $category->setRelation('descendants', $category->descendants)
            );
    }

}
