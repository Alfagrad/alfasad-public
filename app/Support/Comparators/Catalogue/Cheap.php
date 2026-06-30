<?php

namespace App\Support\Comparators\Catalogue;

use App\Enums\Quality as EnumsQuality;
use App\Models\Item;

class Cheap implements Comparable
{
    public static function compare(Item $first, Item $second): bool
    {
        return $first->quality == EnumsQuality::New->value && $second->quality == EnumsQuality::Cheap->value;
    }

    public static function title(): string
    {
        return 'Уцененные';
    }
}
