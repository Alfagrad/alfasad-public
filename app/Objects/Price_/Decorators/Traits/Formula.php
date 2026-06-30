<?php

namespace App\Objects\Price\Decorators\Traits;

use App\Comparators\Interfaces\Comparable;

trait Formula
{

    public function formula(float $price, float $formula, ?Comparable $comparable = null): float
    {
        if (!$comparable || $comparable->compare()) {
            $price = $this->round($price + $price *  $formula / 100);
        }

        return $price;
    }
}
