<?php

namespace App\Support\Searches\Parts;

use App\Models\Item;
use App\Support\Searches\Search;
use App\Support\Searches\Types\Ajax;
use App\Support\Searches\Types\Barcode;
use App\Support\Searches\Types\Code;
use App\Support\Searches\Types\Name;
// use App\Support\Searches\Types\Synonyms;
// use App\Support\Searches\Types\Vendorcode;
use App\Support\Sorts\Sort;
use Illuminate\Database\Eloquent\Builder;

abstract class ByAmount
{
    public static function searches(): array
    {
        return [
            Code::class,
            Name::class,
            Barcode::class,
            Ajax::class,
            /** не используемые типы запроса для поиска товаров */
            // Synonyms::class,
            // Vendorcode::class,
        ];
    }

    public static function builder(): Builder
    {
        return Item::select('items.name', 'items.id_1c')->available();
    }

    public static function search(Builder $builder, array $keywords): Builder
    {
        return Search::apply($builder, static::searches(), $keywords);
    }

    protected static function sort(Builder $builder): Builder
    {
        return Sort::sort($builder, request()->sort);
    }
}
