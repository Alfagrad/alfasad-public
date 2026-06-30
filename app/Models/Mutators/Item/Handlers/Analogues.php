<?php

namespace App\Models\Mutators\Item\Handlers;

use App\Models\Adaptors\Values\ClearDashes;
use App\Models\Item;
use App\Models\Mutators\Item\Handlers\Interfaces\Handlable;
use App\Repositories\ItemRepository;

class Analogues
{
    public static function handle($item): mixed
    {
        $analogueIds = $item->analogues->pluck('id_1c')->toArray();

        return app(ItemRepository::class)
                    ->catalogue(Item::query())
                    ->whereIn('items.id_1c', $analogueIds)->get();
    }
}
