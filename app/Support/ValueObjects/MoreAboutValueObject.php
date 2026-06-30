<?php

namespace App\Support\ValueObjects;

use Stringable;

class MoreAboutValueObject implements Stringable
{
    public readonly string $value;

    public function __construct(?string $value)
    {
        $this->value = (string) $value;
    }

    public function __toString(): string
    {
        return $this->value == 'Подробнее о товаре:' ? '' : $this->value;
    }
}
