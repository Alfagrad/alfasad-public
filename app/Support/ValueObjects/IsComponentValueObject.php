<?php

namespace App\Support\ValueObjects;

class IsComponentValueObject
{
    public readonly int $value;

    public function __construct(?int $value)
    {
        $this->value = $value ?? 0;
        // logger($this->value);
    }

    public function isConsumable(): bool
    {
        return false;
    }

    public function isProduct(): bool
    {
        return $this->value == 0;
    }

    public function isSpare(): bool
    {
        return $this->value == 1;
    }

    public function isWork(): bool
    {
        return $this->value == 2;
    }
}
