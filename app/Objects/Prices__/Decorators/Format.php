<?php

namespace App\Objects\Price\Decorators;

use App\Objects\Price\Decorators\Interfaces\PriceDecorable;

class Format extends Decorator implements PriceDecorable
{

    public function __invoke(): float
    {
        return price(($this->decorator)());
        return $this->round(($this->decorator)());
    }

    // public function multiplier(): float
    // {
    //     return 0;
    // }
}
