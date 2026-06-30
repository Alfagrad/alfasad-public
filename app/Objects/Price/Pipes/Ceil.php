<?php

namespace App\Objects\Price\Pipes;

use App\Objects\Currencies\Currency;

class Ceil
{

    /**
     * @param float|null $max цена выше которой идет округление
     */
    public function __construct(protected ?float $max = null)
    {
        $this->max ??= config('settings.min_mr_price_to_ceil');
    }

    /**
     * Округление цены больше определенного значения
     *
     * @param Currency $currency
     * @param callable $next
     * @return Currency
     */
    public function __invoke(Currency $currency, callable $next): Currency
    {
        if ($currency->get() > $this->max) {
            $currency->set(ceil($currency->get()));
        }

        return $next($currency);
    }
}
