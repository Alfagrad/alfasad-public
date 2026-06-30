<?php

namespace App\Objects\Price\Pipes;

use App\Objects\Currencies\Currency;

class CompareWithMin
{

    public function __construct(protected Currency $min) {}

    public function __invoke(Currency $currency, callable $next): Currency
    {
        $currency->set(max([$currency, $this->min])->get());

        return $next($currency);
    }
}
