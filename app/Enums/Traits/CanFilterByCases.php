<?php

namespace App\Enums\Traits;

trait CanFilterByCases
{

    public static function onlyIfNotEmpty(...$keys): array
    {
        return count($keys) > 0
            ? static::only(...$keys)
            : static::cases();
    }

    public static function only(...$keys): array
    {
        return array_filter(static::cases(), fn(self $case): bool => in_array($case->name, $keys, true));
    }
}
