<?php

namespace App\Objects\Price\Pipes;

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
        $is = fn(Currencies $currency): bool => in_array($price?->slug, $currency->types());

        $currency = match (true) {
            $is(Currencies::USD) => new Usd($price->value),
            $is(Currencies::RUB) => new Rub($price->value),
            $is(Currencies::Hours) => new NormHour($price->value),
            default => new Rub(0)
        };

        // $currency = match (true) {
        //     $is(Currencies::USD) => new Usd($price->pivot->value),
        //     $is(Currencies::RUB) => new Rub($price->pivot->value),
        //     $is(Currencies::Hours) => new NormHour($price->pivot->value),
        //     default => new Rub(0)
        // };

        // dd($currency);

        return $next($currency);
    }
}
