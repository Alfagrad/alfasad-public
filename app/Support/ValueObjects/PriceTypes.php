<?php

namespace App\ValueObjects;

use App\Models\Agreement;

class PriceTypes
{
    /** Доспутные для текущего соглашения */
    public static function default(): array
    {
        return array_merge(
            ['27bb1c97-483d-11ec-9b82-005056a0b35f'],
            self::agreement(profile()->agreement)
        );
    }

    /** По соглашению */
    public static function agreement(Agreement $agreement): array
    {
        return $agreement->price_types->pluck('uuid')->all();
    }
}
