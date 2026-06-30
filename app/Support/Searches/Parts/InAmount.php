<?php

namespace App\Support\Searches\Parts;

use Illuminate\Contracts\Database\Eloquent\Builder;

class InAmount extends ByAmount
{
    public static function get(array $keywords): Builder
    {
        $itemsInAmount = self::builder()->inAmount();
        $itemsInAmount = self::search($itemsInAmount, $keywords);

        return $itemsInAmount;
    }
}
