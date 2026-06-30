<?php

namespace App\Objects\Prices;

use App\Comparators\Adjustable;
use App\Comparators\Also;
use App\Comparators\Interfaces\Comparable;
use App\Models\Agreement;
use App\Models\Item;
use App\Objects\Formulas\AgreementFormula;
use App\Objects\Formulas\Interfaces\Formulable;
use App\Objects\Formulas\Interfaces\Priceable;

class SettingsAgreement
{
    public function __construct(
        public bool $need = true,
        public ?Agreement $agreement = null,
        public ?Comparable $comparable = null,
        public ?Item $item = null
    ) {
        $this->comparable ??= new Also(new Adjustable($item));
        $this->agreement ??= profile()->agreement;
    }

    public function formula(): Formulable&Priceable
    {
        return new AgreementFormula($this->agreement, $this->item);
    }
}
