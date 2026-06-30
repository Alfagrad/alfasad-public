<?php

namespace App\Models\Mutators\Category;

use App\Models\Category;
use Illuminate\Support\Collection;

class ChildsMutator
{

    public function __construct(private Category $category)
    {
    }

    public function flat(array|null|Collection $categories = null, null|string $parentUuid = null): Collection
    {
        $categories ??= $this->category->childs;
        $flatCategories = collect([]);

        foreach ($categories as $category) {
            $flatCategories->push($category);

            if ($category->childs->count() > 0) {
                $flatCategories = $flatCategories->merge($this->flat($category->childs, $category->uuid));
            }
        }

        return $flatCategories;
    }
}
