<?php

namespace App\Support\DTOs\PipePrices;

class DiscountPipePriceDTO implements PipePriceableDTO
{
    public function __construct(
        public readonly float $discount,
        public readonly ?bool $condition = true
    ) {}
}
