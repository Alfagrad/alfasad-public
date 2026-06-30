<?php

namespace App\Support\ValueObjects\Amounts;

use Stringable;

class ExpectedDateValueObject implements Stringable
{
    public function __construct(public readonly AmountValueObject $amount, public readonly int $expected, public readonly string $expected_date) {}

    public function isExpected(): bool
    {
        return !$this->amount->exists() && $this->expected > 0;
    }

    public function __toString(): string
    {
        return $this->isExpected() ? $this->expected_date : '';
    }
}
