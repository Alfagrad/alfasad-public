<?php

namespace App\Support\Comparators\Catalogue;

use App\Models\Item;

class Comparator
{
    public static function compare(?Item $first = null, ?Item $second = null): ?string
    {
        if (!$first || !$second) {
            return null;
        }

        $comparators = [
            OutOfAmount::class
        ];

        foreach ($comparators as $comparator) {
            if ($comparator::compare($first, $second)) {
                return $comparator::title();
            }
        }

        return null;
    }
}
