<?php

namespace App\Objects\Price\Pipes;

use App\Enums\PriceSegmentPartner;
use App\Objects\Currencies\Currency;
use App\Objects\Price\Prices;

class SegmentPartner
{
    public function __construct(private ?PriceSegmentPartner $priceSegmentPartner = null) {}

    public function __invoke(Prices $prices, callable $next): Currency|Prices
    {
        $segment = $this->priceSegmentPartner ?? profile()->price_segment ?? PriceSegmentPartner::DEFAULT;
        $prices = $prices->whereIn('slug', $segment->allPrices());
        return $next($prices);
    }
}
