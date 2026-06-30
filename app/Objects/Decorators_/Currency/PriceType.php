<?php

namespace App\Objects\Decorators\Currency;



use App\Objects\Decorators\Currency\Currencyable;
use App\Objects\Price\Interfaces\Priceable;

class SegmentPartner implements Currencyable
{

    public function __construct(protected Currencyable $decorator, private Priceable $price) {}

    public function __invoke(): float
    {
        return 0;
    }
}
