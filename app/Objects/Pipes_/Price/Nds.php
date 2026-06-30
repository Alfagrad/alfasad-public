<?php

namespace App\Objects\Pipes\Price;

use App\Objects\Currencies\Currency;

class Nds
{

    public function __invoke(Currency $currency, callable $next): Currency
    {
        $currency->set($currency->get() * 1.2);

        return $next($currency);
    }
}
