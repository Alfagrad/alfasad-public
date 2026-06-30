<?php

namespace App\Objects\Price\Decorators;

use App\Objects\Price\Decorators\Interfaces\PriceDecorable;

class Price implements PriceDecorable
{

    public function __construct(private ?float $price = 0)
    {
        $this->price ??= 0;
    }

    public function __invoke(): float
    {
        return $this->price;
    }

    public function head(): self
    {
        return $this;
    }

    public function isUsd(): bool
    {
        return $this instanceof Usd;
    }
}
