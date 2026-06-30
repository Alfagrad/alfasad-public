<?php

namespace App\Support\Searches\Parts;

use App\Models\Item;
use App\Repositories\ItemRepository;
use App\Support\Searches\Types\Barcode;
use App\Support\Searches\Types\Code;
use App\Support\Searches\Types\Name;
use App\Support\Searches\Types\Page;
use Illuminate\Database\Eloquent\Builder;

class PageItems extends ByAmount
{
    public static function searches(): array
    {
        return [
            Code::class,
            Name::class,
            Barcode::class,
            Page::class,
        ];
    }

    public static function get(array $keywords): Builder
    {
        /* all items **/
        $items = app(ItemRepository::class)->catalogue(Item::query());
        /* filter items **/
        $items = self::search($items, $keywords)
            ->available()
            ->notCheap();
        /* sort items **/
        $items = self::sort($items);

        return $items;
    }
}
