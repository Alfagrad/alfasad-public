<?php

namespace App\Objects\Price\Decorators;

use App\Enums\PriceSegmentPartner;
use App\Objects\Price\Decorators\Interfaces\PreparePriceDecorable;

class SegmentPartner implements PreparePriceDecorable
{

    public function __construct(protected PreparePriceDecorable $decorator, private ?PriceSegmentPartner $priceSegmentPartner = null) {}

    public function __invoke(): float
    {
        return 0;
    }
}
