<?php

namespace App\Objects\Pipes\Price;

use App\Comparators\Interfaces\Comparable;
use App\Objects\Currencies\Currency;
use App\Objects\Formulas\Interfaces\Formulable;

class Discount
{

    public function __construct(protected Formulable $formula, protected ?Comparable $comparable = null) {}

    public function __invoke(Currency $currency, callable $next): Currency
    {
        if (!$this->comparable || $this->comparable->compare()) {
            $price = discountFormula($currency->get(), $this->formula->formula());
            $currency->set($price);
        }

        return $next($currency);
    }
}
