<?php

namespace App\Enums;


enum Currencies
{
    case RUB;
    case USD;
    case Hours;

    /** Не забудь добавить цену в PriceTypes */
    public function types(): array
    {
        return match ($this) {
            self::RUB => ['price_rub_a', 'price_rub_b', 'price_rub_c', 'price_rub', 'price_min_rub', 'price_mr_rub', 'price_mr_rub_sale'],
            self::USD => ['price_usd_a', 'price_usd_b', 'price_usd_c', 'price_usd', 'price_min_usd', 'price_mr_usd',  'price_mr_usd_sale'],
            self::Hours => ['norm_hour']
        };
    }

    public static function default(): self
    {
        return self::USD;
    }
}
