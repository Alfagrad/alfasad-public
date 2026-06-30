<?php

namespace App\Objects\Price\Pipes;

use App\Objects\Currencies\Currency;
use App\Objects\Price\SettingsAgreement;

class Agreement
{

    public function __construct(public SettingsAgreement $settings) {}

    public function __invoke(Currency $currency, callable $next): Currency
    {
        if (!$this->settings->need || !$this->isComparable()) {
            return $next($currency);
        }

        /** Абсолютная цена на товар по соглашению */
        $price = $this->settings->formula()->price();
        if ($price > 0) {
            $currency->set($price);
            return $next($currency);
        }

        /** Процентная скидка на товар по соглашению */
        $price = discountFormula($currency->get(), $this->settings->formula()->formula());
        $currency->set($price);

        return $next($currency);
    }

    private function isComparable(): bool
    {
        return !$this->settings->comparable || $this->settings->comparable->compare();
    }
}
