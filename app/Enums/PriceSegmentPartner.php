<?php

namespace App\Enums;

enum PriceSegmentPartner: string
{
    case A = '693e9a80-47f4-11ef-bcb2-000c29350c64';
    case B = '77a6d91b-47f4-11ef-bcb2-000c29350c64';
    case C = '80f6f9d0-47f4-11ef-bcb2-000c29350c64';
    case DEFAULT = '';

    public function priceType(): TypesPrice
    {
        return match ($this) {
            self::A => TypesPrice::A,
            self::B => TypesPrice::B,
            self::C => TypesPrice::C,
            self::DEFAULT => TypesPrice::default(),
        };
    }

    public function prices(): array
    {
        return match ($this) {
            self::A => ['price_rub_a', 'price_usd_a'],
            self::B => ['price_rub_b', 'price_usd_b'],
            self::C => ['price_rub_c', 'price_usd_c'],
            // self::DEFAULT => ['', ''],
            // self::DEFAULT => auth()->check() ? ['', ''] : ['price_rub', 'price_usd'],
            self::DEFAULT => ['price_rub', 'price_usd'],
        };
    }

    public function allPrices(): array
    {
        $others = ['price_mr_rub', 'price_mr_usd', 'price_min_rub', 'price_min_usd'];
        $defaults = ['price_rub', 'price_usd'];
        $prices = match ($this) {
            self::A => ['price_rub_a', 'price_usd_a'],
            self::B => ['price_rub_b', 'price_usd_b'],
            self::C => ['price_rub_c', 'price_usd_c'],
            self::DEFAULT => $defaults,
        };
        return array_merge($prices, $defaults, $others);
    }

    public function rub(): string
    {
        return $this->prices()[0];
    }

    public function rubs(): array
    {
        return [$this->rub(), 'price_rub'];
    }

    public function usd(): string
    {
        return $this->prices()[1];
    }

    public function usds(): array
    {
        return [$this->usd(), 'price_usd'];
    }

    public static function values(): array
    {
        return array_filter(array_column(self::cases(), 'value'));
    }

    public static function first(array $segments = []): ?self
    {
        return self::tryFrom(
            array_values(
                array_intersect(self::values(), $segments)
            )[0] ?? ''
        );
    }
}
