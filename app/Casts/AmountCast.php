<?php

namespace App\Casts;

use App\Support\Factories\AmountValueObjectFactory;
use App\Support\ValueObjects\Amounts\ExpectedDateValueObject;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;

class AmountCast implements CastsAttributes
{

    /**
     * Cast the given value.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function get(Model $model, string $key, mixed $value, array $attributes): mixed
    {
        $args = [
            'amount' => $attributes['amount'] ?? 0,
            'expected' => $attributes['expected'] ?? 0,
            'expected_date' => $attributes['expected_date'] ?? '',
        ];

        return match ($key) {
            'expected_date' => new ExpectedDateValueObject(...$args),
            'amount' => AmountValueObjectFactory::make(...$args),
            // 'expected',
            default => $value
        };
    }

    /**
     * Prepare the given value for storage.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function set(Model $model, string $key, mixed $value, array $attributes): mixed
    {
        return $value;
    }
}
