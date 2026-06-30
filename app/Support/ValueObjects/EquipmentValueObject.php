<?php

namespace App\Support\ValueObjects;

use Stringable;

class EquipmentValueObject implements Stringable
{
    public readonly string $value;

    public function __construct(?string $value)
    {
        $this->value = (string) $value;
    }

    public function __toString(): string
    {
        return trim(preg_replace('| +|', ' ', $this->value));
    }
}
