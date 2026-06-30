<?php

namespace App\Support\ValueObjects\Prices;

use App\Support\DTOs\PipePrices\DiscountPipePriceDTO;
use App\Support\DTOs\PriceValueObjectDTO;
use App\Support\Pipes\Prices\Discount;
use App\Support\Pipes\Prices\NDS;

class OptVO extends PriceVO
{
    public readonly float $price;
    public readonly float $priceWithoutDiscount;

    public function __construct(PriceValueObjectDTO $dto)
    {
        parent::__construct($dto);

        $priceWithouDiscount = NDS::handle($dto->price);
        $priceD = NDS::handle($dto->priceD);
        $this->priceWithoutDiscount = price($priceWithouDiscount > $priceD ? $priceWithouDiscount : $priceD);

        $this->price = price(Discount::handle(
            $this->priceWithoutDiscount,
            new DiscountPipePriceDTO($this->discount->ratio)
        ));
    }
}
