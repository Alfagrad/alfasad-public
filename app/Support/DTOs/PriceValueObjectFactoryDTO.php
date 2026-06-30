<?php

namespace App\Support\DTOs;

use App\Models\Discount;
use App\Models\Item;
use App\Support\DTOs\Traits\CanCopyWith;

class PriceValueObjectFactoryDTO
{
    use CanCopyWith;

    public function __construct(
        public readonly Item $item,
        public readonly string $key,
        public readonly ?float $value,
        public readonly array $attributes = [],
        public readonly ?Discount $discount = null,
    ) {}

    public function item(Item $item): static
    {
        return $this->copyWith(compact('item'));
    }

    public function key(string $key): static
    {
        return $this->copyWith(compact('key'));
    }

    public function value(float $value): static
    {
        return $this->copyWith(compact('value'));
    }

    public function attributes(array $attributes): static
    {
        return $this->copyWith(compact('attributes'));
    }

    public function discount(?Discount $discount = null): static
    {
        return $this->copyWith(compact('discount'));
    }
}
