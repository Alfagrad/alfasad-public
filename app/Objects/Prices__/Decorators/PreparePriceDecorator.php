<?php

namespace App\Objects\Prices\Decorators;

use App\Objects\Price\Decorators\Interfaces\PreparePriceDecorable;

class PreparePriceDecorator
{

    public function __construct(protected PreparePriceDecorable $decorator) {}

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
