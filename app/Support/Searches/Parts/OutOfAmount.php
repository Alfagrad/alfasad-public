<?php

namespace App\Support\Searches\Parts;

use Illuminate\Contracts\Database\Eloquent\Builder;

class OutOfAmount extends ByAmount
{
    public static function get(array $keywords): Builder
    {
        $itemsOutOfAmount = self::builder()->outOfAmount();
        $itemsOutOfAmount = self::search($itemsOutOfAmount, $keywords);
        // $itemsOutOfAmount = self::sort($itemsOutOfAmount);

        return $itemsOutOfAmount;
    }
}
