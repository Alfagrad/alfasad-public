<?php

namespace App\Objects\Price\Decorators;

use App\Objects\Price\Decorators\Interfaces\PriceDecorable;

class Nds extends Decorator implements PriceDecorable
{

    public function __invoke(): float
    {
        return $this->round(($this->decorator)() * 1.2);
        // return ($this->PriceDecorable)() * $this->multiplier();
    }

    // public function multiplier(): float
    // {
    //     return 1.2;
    // }
}
