<?php

namespace App\Support\Pipes\Prices;

use App\Support\DTOs\PipePrices\PipePriceableDTO;

interface Priceable
{
    public static function handle(float $price, ?PipePriceableDTO $dto = null): float;
}
