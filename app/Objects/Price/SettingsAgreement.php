<?php

namespace App\Objects\Price;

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
        // Проверяем, существует ли профиль, прежде чем использовать его
        $profile = profile(); // Если профиль не найден, можно вернуть дефолтное значение
        if ($profile) {
            $this->agreement ??= $profile->agreement;
        }

        // Если $comparable не передан, создаем его по умолчанию
        $this->comparable ??= new Also(new Adjustable($item));
    }

    public function formula(): Formulable&Priceable
    {
        return new AgreementFormula($this->agreement, $this->item);
    }
}

