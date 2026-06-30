<?php

namespace App\Support\Pipes\Prices;

class Discount
{
    public static function handle(float $price, float $discount, ?bool $condition): float
    {
        $condition ??= false;
        $price = $condition && $discount > 0
            ? $price * $discount
            : $price;
        return $price;
    }
}
