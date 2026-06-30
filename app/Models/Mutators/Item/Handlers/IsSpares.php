<?php

namespace App\Models\Mutators\Item\Handlers;

use App\Enums\SegmentsNomenclature;
use App\Models\Adaptors\Values\ClearDashes;
use App\Models\Item;
use App\Models\Mutators\Item\Handlers\Interfaces\Handlable;

class IsSpares
{
    public static function handle($item): mixed
    {
        return $item?->segments->pluck('uuid')->contains(SegmentsNomenclature::Spares->value);
    }
}
