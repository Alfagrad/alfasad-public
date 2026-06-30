<?php

namespace App\Objects\Price\Decorators;

use App\Enums\PriceSegmentPartner;
use App\Objects\Price\Decorators\Interfaces\PriceDecorable;

class SegmentPartner implements PriceDecorable
{

    public function __construct(private ?PriceSegmentPartner $priceSegmentPartner = null)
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
