<?php

namespace App\Objects\Prices;

use App\Enums\PriceSegmentPartner;

class Settings
{
    public PriceSegmentPartner $priceSegmentPartner = PriceSegmentPartner::DEFAULT;
}
