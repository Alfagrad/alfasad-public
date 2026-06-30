<?php

namespace App\Objects\Price;

use App\Objects\Price\Interfaces\Priceable;

class MrPrice extends BasePrice implements Priceable
{

    protected string $rubKey = 'price_mr_rub';
    protected string $usdKey = 'price_mr_usd';
}
