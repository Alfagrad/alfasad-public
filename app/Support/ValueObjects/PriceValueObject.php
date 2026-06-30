<?php

namespace App\Support\ValueObjects;

use Stringable;

class PriceValueObject implements Stringable
{

    public function __construct(
        private readonly float $price
    ) {}

    public function price(): float
    {
        return price($this->price);
    }

    public function compare(self $comparable): bool
    {
        return $this->price() < $comparable->price();
    }

    public function withUnits(): string
    {
        return $this->__toString() . ' руб';
    }

    public function __toString(): string
    {
        return $this->price();
    }
}
