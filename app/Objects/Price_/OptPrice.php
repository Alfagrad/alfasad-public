<?php

namespace App\Objects\Price;

use App\Enums\PriceSegmentPartner;
use App\Objects\Price\Decorators\Interfaces\PriceDecorable;
use App\Objects\Price\Interfaces\Priceable;

class OptPrice extends BasePrice implements Priceable
{

    protected string $rubKey = 'price_rub';
    protected string $usdKey = 'price_usd';

    // public function __construct(private Prices $prices)
    // {
    //     parent::__construct(...func_get_args());
    //     $segment = profile()->price_segment;
    //     $this->rubKey = $segment->rub();
    //     $this->usdKey = $segment->usd();
    // }

    public function rub(?float $price = null, ?PriceSegmentPartner $priceSegment = null): PriceDecorable
    {
        $price = $this->whereIn($this->priceSegment($priceSegment)->rub(), $this->rubKey);
        return parent::{__FUNCTION__}($price, $priceSegment);
    }

    public function usd(?float $price = null, ?PriceSegmentPartner $priceSegment = null): PriceDecorable
    {
        $price = $this->whereIn($this->priceSegment($priceSegment)->usd(), $this->usdKey);
        return parent::{__FUNCTION__}($price, $priceSegment);
    }

    private function priceSegment(?PriceSegmentPartner $default = null): PriceSegmentPartner
    {
        return profile()->partner?->price_segment ?? $default ?? PriceSegmentPartner::DEFAULT;
    }
}
