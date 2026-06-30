<?php

namespace App\Objects\Pipes\Price;

use App\Objects\Currencies\Currency;

class CompareWithMin
{

    public function __construct(protected Currency $min) {}

    public function __invoke(Currency $currency, callable $next): Currency
    {
        $currency->set(max([$currency->get(), $this->min->get()]));

        return $next($currency);
    }
}
