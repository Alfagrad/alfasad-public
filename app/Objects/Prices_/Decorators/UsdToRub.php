<?php

namespace App\Objects\Price\Decorators;

use App\Objects\Price\Decorators\Interfaces\PriceDecorable;

class UsdToRub extends Decorator implements PriceDecorable
{

    public function __invoke(): float
    {
        return $this->round(($this->decorator)() * setting('header_usd'));
        // return ($this->PriceDecorable)() * $this->multiplier();
    }

    // public function multiplier(): float
    // {
    //     return setting('header_usd');
    // }
}
