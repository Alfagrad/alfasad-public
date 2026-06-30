<?php

namespace App\Support\ValueObjects\Prices;

use App\Support\DTOs\PipePrices\DiscountPipePriceDTO;
use App\Support\DTOs\PriceValueObjectDTO;
use App\Support\Pipes\Prices\Discount;

class MrVO extends PriceVO
{
    public readonly float $price;
    public readonly float $priceWithoutDiscount;

    public function __construct(PriceValueObjectDTO $dto)
    {
        parent::__construct($dto);
        $this->priceWithoutDiscount = price($dto->price);
        $this->price = price(Discount::handle(
            $this->priceWithoutDiscount,
            new DiscountPipePriceDTO($this->discount->ratio, $this->discount->apply_to_mrc)
        ));
    }
}
