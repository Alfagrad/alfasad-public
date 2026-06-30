<?php

namespace App\Support\ValueObjects;

use App\Repositories\AgreementRepository;

class PriceTypeValueObject
{
    public static function default(): string
    {
        return AgreementRepository::current()->price_type?->uuid
            ?? profile()->priceSegment->priceType()->value;
    }
}
