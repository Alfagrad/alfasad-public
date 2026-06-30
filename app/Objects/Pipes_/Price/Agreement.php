<?php

namespace App\Objects\Pipes\Price;

use App\Comparators\Interfaces\Comparable;
use App\Objects\Currencies\Currency;
use App\Objects\Formulas\Interfaces\Formulable;
use App\Objects\Formulas\Interfaces\Priceable;

class Agreement
{

    public function __construct(protected Formulable&Priceable $formula, protected ?Comparable $comparable = null) {}

    public function __invoke(Currency $currency, callable $next): Currency
    {
        /** Абсолютная цена на товар по соглашению */
        $price = $this->formula->price();
        if ($price > 0) {
            $currency->set($price);
            return $next($currency);
        }

        /** Процентная скидка на товар по соглашению */
        if (!$this->comparable || $this->comparable->compare()) {
            $price = discountFormula($currency->get(), $this->formula->formula());
            $currency->set($price);
        }

        return $next($currency);
    }
}
