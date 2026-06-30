<?php

namespace App\Objects\Prices;

use App\Objects\Price\Prices;

class Price
{
    protected string $rubKey = '';
    protected string $usdKey = '';

    public function __construct(private Prices $prices, protected ?Settings $settings = null) {}
}
