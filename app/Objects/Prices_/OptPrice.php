<?php

namespace App\Objects\Price;

use App\Enums\PriceSegmentPartner;
use App\Objects\Price\Decorators\Interfaces\PriceDecorable;
use App\Objects\Price\Interfaces\Priceable;

class OptPrice extends BasePrice implements Priceable
{

    protected string $rubKey = 'price_rub';
    protected string $usdKey = 'price_usd';

    public function __construct(private Prices $prices)
    {
        parent::__construct(...func_get_args());
        $segment = profile()->price_segment;
        $this->rubKey = $segment->rubs();
        $this->usdKey = $segment->usds();
    }
}
