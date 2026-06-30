<?php

namespace App\Objects\Decorators\Currency;



use App\Enums\PriceSegmentPartner;
use App\Objects\Decorators\Currency\Currencyable;

class SegmentPartner implements Currencyable
{

    public function __construct(private ?PriceSegmentPartner $priceSegmentPartner = null)
    {
        $this->price ??= 0;
    }

    public function __invoke(): float
    {
        return $this->price;
    }
}
