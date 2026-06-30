<?php

namespace App\Objects\Pipes\Price;

use App\Enums\PriceTypes;
use App\Objects\Price\Prices;

class PriceType
{

    public function __construct(private ?PriceTypes $type = null)
    {
        $this->type ??= PriceTypes::default();
    }

    public function __invoke(Prices $prices, callable $next): Prices
    {
        $prices = $prices->whereIn('slug', $this->type->types());
        return $next($prices);
    }
}
