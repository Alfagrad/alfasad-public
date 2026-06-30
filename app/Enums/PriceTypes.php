<?php

namespace App\Enums;


enum PriceTypes
{
    case Opt;
    case Mr;
    case Min;

    /** Не забудь добавить цену в Currencies */
    public function types(): array
    {
        return match ($this) {
            self::Opt => ['price_rub', 'price_usd', 'price_usd_a', 'price_usd_b', 'price_usd_c', 'price_rub_a', 'price_rub_b', 'price_rub_c', 'norm_hour'],
            self::Mr => ['price_mr_rub', 'price_mr_usd', 'price_mr_rub_sale', 'price_mr_usd_sale'],
            self::Min => ['price_min_rub', 'price_min_usd']
        };
    }

    public static function default(): self
    {
        return self::Opt;
    }
}
