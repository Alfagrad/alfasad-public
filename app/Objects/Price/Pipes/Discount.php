<?php

namespace App\Objects\Price\Pipes;

use App\Objects\Currencies\Currency;
use App\Objects\Price\SettingsDiscount;

class Discount
{

    public function __construct(private SettingsDiscount $settings) {}

    public function __invoke(Currency $currency, callable $next): Currency
    {
        if ($this->settings->need && $this->isComparable()) {
            $price = discountFormula($currency->get(), $this->settings->formula()->formula());
            $currency->set($price);
        }

        return $next($currency);
    }

    private function isComparable(): bool
    {
        return !$this->settings->comparable || $this->settings->comparable->compare();
    }
}
