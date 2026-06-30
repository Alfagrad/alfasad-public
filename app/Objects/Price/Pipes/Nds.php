<?php

namespace App\Objects\Price\Pipes;

use App\Objects\Currencies\Currency;
use App\Objects\Price\SettingsNds;

class Nds
{

    public function __construct(private SettingsNds $settings) {}

    public function __invoke(Currency $currency, callable $next): Currency
    {
        if ($this->settings->need) {
            $currency->set($currency->get() * 1.2);
        }

        return $next($currency);
    }
}
