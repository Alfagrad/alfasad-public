<?php

namespace App\Support\Searches\Parts;

use App\Models\Item;
use App\Repositories\ItemRepository;
use App\Support\Searches\Types\Barcode;
use App\Support\Searches\Types\Code;
use App\Support\Searches\Types\Name;
use App\Support\Searches\Types\Page;
use App\Support\Searches\Types\Synonyms;
use App\Support\Searches\Types\Vendorcode;
use Illuminate\Contracts\Database\Eloquent\Builder;

class Products extends ByAmount
{
    public static function searches(): array
    {
        return [
            Code::class,
            Name::class,
            Synonyms::class,
            Barcode::class,
            Vendorcode::class,
            Page::class,
        ];
    }

    public static function get(array $keywords): Builder
    {
        $items = app(ItemRepository::class)->catalogue(Item::query())->product();
        $items = self::search($items, $keywords);
        $items = self::sort($items);

        return $items;
    }
}
