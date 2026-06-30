<?php

namespace App\Objects\Price\Decorators;

use App\Comparators\Interfaces\Comparable;
use App\Objects\Formulas\Interfaces\Formulable;
use App\Objects\Formulas\Interfaces\Priceable;
use App\Objects\Price\Decorators\Interfaces\PriceDecorable;
use App\Objects\Price\Decorators\Traits\Formula;

class Agreement extends Decorator implements PriceDecorable
{

    use Formula;

    public function __construct(PriceDecorable $decorator, protected Formulable&Priceable $formula, protected ?Comparable $comparable = null)
    {
        parent::__construct($decorator);
    }

    public function __invoke(): float
    {
        $price = $this->formula->price();
        if ($price > 0) {
            return $price;
        }

        $price = ($this->decorator)();
        $price = $this->formula($price, $this->formula->formula(), $this->comparable);

        return $price;
    }
}
