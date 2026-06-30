<?php

namespace App\Support\Searches\Parts;

use App\Models\Category;
use App\Support\Searches\Types\Code;
use App\Support\Searches\Types\Name;
use App\Support\Searches\Search;
use Illuminate\Contracts\Database\Eloquent\Builder;

class Categories
{
    public static function get(array $keywords): Builder
    {
        $categories = Category::select('name', 'id_1c', 'is_hide', 'parent_uuid')->available()->orderBy('default_sort');
        $searches = [
            Code::class,
            Name::class,
        ];
        $categories = Search::apply($categories, $searches, $keywords);
        return $categories;
    }
}
