<?php

namespace App\Objects\Price\Interfaces;

use App\Objects\Price\Decorators\Interfaces\PriceDecorable;

interface Priceable
{

    public function __invoke(): PriceDecorable;
    public function rub(): PriceDecorable;
    public function usd(): PriceDecorable;
}
