<?php

namespace App\Objects\Price\Pipes;

use App\Enums\Currencies;
use App\Objects\Currencies\Currency;
use App\Objects\Currencies\Rub;
use App\Objects\Currencies\Usd;

class UsdToRub
{

    public function __construct(private ?Currencies $currency = null) {}

    public function __invoke(Currency $currency, callable $next): Currency
    {
        if ($this->currency !== Currencies::USD && $currency instanceof Usd) {
            $currency = new Rub($currency->get() * setting('header_usd'));
        }
        return $next($currency);
    }
}
