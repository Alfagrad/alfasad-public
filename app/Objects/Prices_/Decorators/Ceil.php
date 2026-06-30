<?php

namespace App\Objects\Price\Decorators;

use App\Objects\Price\Decorators\Interfaces\PriceDecorable;

class Ceil extends Decorator implements PriceDecorable
{


    public function __invoke(): float
    {
        $price =  ($this->decorator)();
        if ($price > config('settings.min_mr_price_to_ceil')) {
            // if ($price > $this->multiplier()) {
            $price = ceil($price);
        }
        return $this->round($price);
    }

    // public function multiplier(): float
    // {
    //     return config('settings.min_mr_price_to_ceil');
    // }
}
