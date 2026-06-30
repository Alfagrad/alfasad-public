<?php

namespace App\Objects\Price\Pipes;

use App\Enums\PriceTypes;
use App\Objects\Currencies\Currency;
use App\Objects\Price\Prices;

class PriceType
{

    public function __construct(private ?PriceTypes $type = null)
    {
        $this->type ??= PriceTypes::default();
    }

    public function __invoke(Prices $prices, callable $next): Currency|Prices
    {
        $prices = $prices->whereIn('slug', $this->type->types());
        return $next($prices);
    }
}
