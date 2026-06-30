<?php

namespace App\Objects\Pipes\Price;

use App\Enums\Currencies;
use App\Objects\Price\Prices;

class Currency
{

    public function __construct(private ?Currencies $currency = null)
    {
        // $this->currency ??= Currencies::default();
    }

    public function __invoke(Prices $prices, callable $next): Prices
    {
        /**
         * Если валюта не передана
         * - берем BYN
         * - - берем сегментный
         * - - если нет - берем общий
         * - берем USD
         * - - берем сегментный
         * - - если нет - берем общий
         * Если передана
         * - берем сегментный
         * - если нет - берем общий
         */

        /** Коллбэк для сортировки цен от предпочитаемой */
        $sort = fn(Currencies $currency, Prices $all): Prices => (new Prices($currency->types()))->flip()->intersectByKeys($all)->merge($all);

        /** Коллбэк для поиска цен по сегменту */
        $get = fn(Currencies $currency): Prices => $sort($currency, $prices->whereIn('slug', $currency->types()));

        /** Если передана валюта, то получаем и возвращаем */
        if (!is_null($this->currency)) {
            $currencyPrices = $get($this->currency);
            return $next($currencyPrices);
        }

        /** Получаем цену в рублях и возвращаем если есть */
        $bynPrices = $get(Currencies::RUB);
        // if ($bynPrices instanceof \App\Objects\Currencies\Rub) {
        //     dd($bynPrices);
        // }
        if ($bynPrices->count() > 0) {
            return $next($bynPrices);
        }

        /** Получаем цену в долларах и возвращаем */
        $usdPrices = $get(Currencies::USD);
        return $next($usdPrices);
    }
}
