<?php

namespace App\Objects\Prices\Decorators;

use App\Objects\Price\Decorators\Interfaces\PriceDecorable;

class Decorator
{

    public function __construct(protected PriceDecorable $decorator) {}

    protected function round(float $price): float
    {
        // return $price;
        // return floor($price * 100) / 100;
        return round($price, 2);
    }

    // public function __get(string $name): PriceDecorable
    // {
    //     return !method_exists($this->decorator, 'head') || (!$callable || $callable($this->decorator))
    //         ? $this->decorator
    //         : $this->decorator->head();
    // }

    // public function head(?callable $callable = null): PriceDecorable
    // {
    //     return !method_exists($this->decorator, 'head') || (!$callable || $callable($this->decorator))
    //         ? $this->decorator
    //         : $this->decorator->head();
    // }
}
