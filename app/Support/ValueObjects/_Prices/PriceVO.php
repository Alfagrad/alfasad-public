<?php

namespace App\Support\ValueObjects\Prices;

use App\Models\Discount;
use App\Support\DTOs\PriceValueObjectDTO;
use Stringable;

class PriceVO implements Stringable
{

    public readonly Discount $discount;

    public function __construct(PriceValueObjectDTO $dto)
    {
        $this->discount = $dto->discount;
    }

    public function price(): float
    {
        return $this->price;
    }

    public function isDiscounted(): bool
    {
        return $this->price < $this->priceWithoutDiscount;
    }

    public function __toString(): string
    {
        return $this->price;
    }
}
