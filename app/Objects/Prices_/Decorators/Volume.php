<?php

namespace App\Objects\Price\Decorators;

use App\Objects\Price\Decorators\Interfaces\PriceDecorable;

class Volume extends Decorator implements PriceDecorable
{

    public function __construct(PriceDecorable $decorator, private int $volume = 1)
    {
        parent::__construct($decorator);
    }

    public function __invoke(): float
    {
        $price =  ($this->decorator)() * $this->volume;
        return $this->round($price);
    }

    // public function multiplier(): float
    // {
    //     return config('settings.min_mr_price_to_ceil');
    // }
}
