<?php

namespace App\Support\ValueObjects;

use Stringable;

class WeightValueObject implements Stringable
{
    public readonly float $value;

    public function __construct(?float $value)
    {
        $this->value = (float) $value;
    }

    public function exists(): bool
    {
        return $this->value > 0;
    }

    public function __toString(): string
    {
        return $this->exists() ? str_replace('.', ',', $this->value) . ' кг' : '';
    }
}
