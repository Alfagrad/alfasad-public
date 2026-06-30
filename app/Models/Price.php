<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;

class Price extends AdditionalItemData
{
    public function priceRub(): Attribute
    {
        return Attribute::make(
            get: fn(?float $value, array $attributes) : ?float => $this->addNDS($this->calculatePrice('price_rub', 'price_usd')),
        );
    }

    public function priceUsd(): Attribute
    {
        return Attribute::make(
            get: fn(?float $value) : ?float => $this->addNDS($value),
        );
    }

    public function priceMrRub(): Attribute
    {
        return Attribute::make(
            get: fn(?float $value, array $attributes) : ?float => $this->addNDS($this->calculatePrice('price_mr_rub', 'price_mr_usd')),
        );
    }

    public function priceMinRub(): Attribute
    {
        return Attribute::make(
            get: fn(?float $value, array $attributes) : ?float => $this->addNDS($this->calculatePrice('price_min_rub', 'price_min_usd')),
        );
    }

    public function priceMinUsd(): Attribute
    {
        return Attribute::make(
            get: fn(?float $value, array $attributes) : ?float => $this->addNDS($value),
        );
    }

    private function calculatePrice(string $rubKey, string $usdKey): ?float
    {
        return $this->getRawOriginal($rubKey) ?? ($this->getRawOriginal($usdKey) * setting('header_usd'));
    }

    private function addNDS(?float $price): ?float
    {
        return $price * 1.2;
    }
}
