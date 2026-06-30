<?php

namespace App\Support\Factories;

use App\Enums\AmountStatuses;
use App\Support\ValueObjects\Amounts\AmountValueObject;

class AmountValueObjectFactory
{
    public static function make(int $amount, int $expected, string $expected_date, int $min = 0): AmountValueObject
    {
        $status = match (true) {
            $amount <= 0 && ($expected ?? 0) > 0 => AmountStatuses::Expected, // expected
            $amount > config('settings.amount.max') => AmountStatuses::Lot, // > 10
            $amount >= config('settings.amount.mid') => AmountStatuses::Mid, // 5-10
            $amount <= $min => AmountStatuses::None, // 0
            default => AmountStatuses::Few
        };

        return new AmountValueObject($amount, $status);
    }
}
