<?php

namespace App\Support\Comparators\Catalogue;

use App\Models\Item;

class OutOfAmount implements Comparable
{
    public static function compare(Item $first, Item $second): bool
    {
        return $first->getRawOriginal('amount') > 0 && $second->getRawOriginal('amount') <= 0;
    }

    public static function title(): string
    {
        return 'Нет в наличии';
    }
}
