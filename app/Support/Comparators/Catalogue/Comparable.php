<?php

namespace App\Support\Comparators\Catalogue;

use App\Models\Item;

interface Comparable
{
    public static function compare(Item $first, Item $second): bool;
    public static function title(): string;
}
