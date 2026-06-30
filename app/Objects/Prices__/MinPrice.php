<?php

namespace App\Objects\Price;

use App\Objects\Price\Interfaces\Priceable;

class MinPrice extends BasePrice implements Priceable
{

    protected string $rubKey = 'price_min_rub';
    protected string $usdKey = 'price_min_usd';
}
