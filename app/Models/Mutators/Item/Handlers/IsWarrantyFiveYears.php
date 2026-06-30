<?php

namespace App\Models\Mutators\Item\Handlers;

use App\Enums\SegmentsNomenclature;
use App\Models\Mutators\Item\Handlers\Interfaces\Handlable;

class IsWarrantyFiveYears
{

    public static function handle($item): mixed
    {
        return $item?->segments->pluck('uuid')->contains(SegmentsNomenclature::ProductOfTheWarranty->value);
    }
}
