<?php

namespace App\Objects\Pipes\Price;

use App\Objects\Currencies\Currency;
use App\Objects\Currencies\Rub;
use App\Objects\Currencies\Usd;

class UsdToRub
{
    public function __invoke(Currency $currency, callable $next): Currency
    {
        if ($currency instanceof Usd) {
            $currency = new Rub($currency->get() * setting('header_usd'));
        }
        return $next($currency);
    }
}
