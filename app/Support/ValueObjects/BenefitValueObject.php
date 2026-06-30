<?php

namespace App\Support\ValueObjects;

use Stringable;

class BenefitValueObject implements Stringable
{
    public readonly float $value;
    public readonly string $title;
    public readonly string $unit;

    public function __construct(PriceValueObject $opt, PriceValueObject $optD)
    {
        $opt = $opt->price();
        $optD = $optD->price();
        $this->value = match (true) {
            min($opt, $optD) <= 0 => 0, // Одна из цен меньше или равна нулю
            default => round(($optD - $opt) / $optD  * 100)
            // default => round(($optD - $opt) / $optD  * 100, 2)
        };
        $this->unit = '%';
        $this->title = 'Скидка';
    }

    public function isBenefited(): bool
    {
        return $this->value > 0;
    }

    public function __toString(): string
    {
        return $this->value . ' ' . $this->unit;
    }
}
