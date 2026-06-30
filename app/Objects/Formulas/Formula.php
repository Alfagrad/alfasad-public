<?php

namespace App\Objects\Formulas;

use App\Objects\Formulas\Interfaces\Formulable;

class Formula implements Formulable
{

    public function __construct(protected ?float $formula = null) {}

    public function formula(): float
    {
        return $this->formula ?? 0;
    }
}
