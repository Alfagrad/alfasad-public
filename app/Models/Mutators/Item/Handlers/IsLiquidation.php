<?php

namespace App\Models\Mutators\Item\Handlers;

use App\Enums\SegmentsNomenclature;
use App\Models\Mutators\Item\Handlers\Interfaces\Handlable;

class IsLiquidation
{
    public static function handle($item): bool
    {
        return in_array(SegmentsNomenclature::Liquidation->value, array_column((array)$item?->segments_json ?? [], 'uuid'));
    }
}

