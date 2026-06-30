<?php

namespace App\Enums;

use App\Models\Discount;
use App\Models\Item;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

enum SelectionItemTypes: int
{
    case Any = 0;
    case List = 1;
    case Segment = 2;
    case Query = 3;

    public function filter(Discount $discount, Item $item): bool
    {
        return match ($this) {
            self::Any => true,
            self::Query,
            self::List => in_array($item->uuid, $discount->items->pluck('uuid')->all()),
            self::Segment => in_array($discount->segment_nomenclature_uuid, $item->segments->pluck('uuid')->all()),
        };
    }

    public function items(Discount $discount): BelongsToMany|Builder
    {
        return match ($this) {
            self::Any => Item::query()->select('items.uuid'),
            self::Query,
            self::List => $discount->items()->select('items.uuid'),
            self::Segment => $discount->segment->items()->select('items.uuid'),
        };
    }
}
