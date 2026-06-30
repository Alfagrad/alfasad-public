<?php

namespace App\Objects\Price\Decorators;

use App\Enums\PriceSegmentPartner;
use App\Objects\Price\Decorators\Interfaces\PreparePriceDecorable;
use App\Objects\Price\Decorators\Interfaces\PriceDecorable;
use App\Objects\Price\Interfaces\Priceable;

class SegmentPartner implements PreparePriceDecorable
{

    public function __construct(protected PreparePriceDecorable $decorator, private Priceable $price) {}

    public function __invoke(): float
    {
        return 0;
    }
}
