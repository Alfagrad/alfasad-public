<?php

namespace App\Objects\Decorators\Currency;

use App\Enums\PriceSegmentPartner;
use App\Objects\Decorators\Currency\Currencyable;

class SegmentPartner implements Currencyable
{

    public function __construct(protected Currencyable $decorator, private ?PriceSegmentPartner $priceSegmentPartner = null) {}

    public function __invoke(): float
    {
        return 0;
    }
}
