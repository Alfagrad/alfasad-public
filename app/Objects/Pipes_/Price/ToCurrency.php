<?php

namespace App\Objects\Pipes\Price;

use App\Enums\Currencies;
use App\Objects\Currencies\Currency;
use App\Objects\Currencies\NormHour;
use App\Objects\Currencies\Rub;
use App\Objects\Currencies\Usd;
use App\Objects\Price\Prices;

class ToCurrency
{
    public function __invoke(Prices $prices, callable $next): Currency
    {
        $price = $prices->first();

        /** Коллбэк проверяет входит ли ключ цены в валюту */
        $is = fn(Currencies $currency): bool => in_array($price->slug, $currency->types());

        $currency = match (true) {
            $is(Currencies::USD) => new Usd($price->pivot->value),
            $is(Currencies::RUB) => new Rub($price->pivot->value),
            $is(Currencies::Hours) => new NormHour($price->pivot->value),
        };

        dd($currency);

        return $next($currency);
    }
}
