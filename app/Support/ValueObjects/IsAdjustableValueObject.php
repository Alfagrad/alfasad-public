<?php

namespace App\Support\ValueObjects;

use Stringable;

class IsAdjustableValueObject implements Stringable
{
    public readonly bool $value;

    public function __construct(?bool $value)
    {
        $this->value = (bool) $value;
    }

    public function __toString(): string
    {
        return $this->value ? 'да' : 'нет';
    }
}
