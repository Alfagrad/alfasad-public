<?php

namespace App\Objects\Price\Pipes;

use App\Enums\Currencies;
use App\Objects\Currencies\Currency as CurrenciesCurrency;
use App\Objects\Price\Prices;

class Currency
{

    public function __construct(private ?Currencies $currency = null)
    {
        // $this->currency ??= Currencies::default();
    }

    public function __invoke(Prices $prices, callable $next): CurrenciesCurrency|Prices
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
        $sort = fn(Currencies $currency, Prices $all): Prices => (new Prices($currency->types()))
            ->flip()
            ->intersectByKeys(
                $all->pluck('slug')->flip()
            )
            ->merge($all->keyBy('slug'));

        /** Коллбэк для поиска цен по сегменту */
        $get = fn(Currencies $currency): Prices => $sort($currency, $prices->whereIn('slug', $currency->types()));

        /** Если передана валюта, то получаем и возвращаем */
        if (!is_null($this->currency)) {
            $currencyPrices = $get($this->currency);
            return $next($currencyPrices);
        }

        /** Получаем цену в рублях и возвращаем если есть */
        $bynPrices = $get(Currencies::RUB);
        // if ($bynPrices->count() > 0 && $bynPrices->first()?->pivot?->value > 0) {
        if ($bynPrices->count() > 0 && $bynPrices->first()?->value > 0) {
            return $next($bynPrices);
        }

        /** Получаем цену в долларах и возвращаем */
        $usdPrices = $get(Currencies::USD);
        return $next($usdPrices);
    }
}
