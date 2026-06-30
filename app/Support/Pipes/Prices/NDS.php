<?php

namespace App\Support\Pipes\Prices;

class NDS
{
    public static function handle(?float $price): float
    {
        return $price * 1.2;
    }
}
