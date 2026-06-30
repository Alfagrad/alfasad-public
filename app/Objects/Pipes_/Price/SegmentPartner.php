<?php

namespace App\Objects\Pipes\Price;

use App\Enums\PriceSegmentPartner;
use App\Models\Item;
use App\Objects\Price\Prices;

class SegmentPartner
{
    public function __construct(private ?PriceSegmentPartner $priceSegmentPartner = null) {}

    public function __invoke(Prices $prices, callable $next): Prices
    {
        $segment = $this->priceSegmentPartner ?? profile()->price_segment ?? PriceSegmentPartner::DEFAULT;
        $prices = $prices->whereIn('slug', $segment->allPrices());
        return $next($prices);
    }
}
