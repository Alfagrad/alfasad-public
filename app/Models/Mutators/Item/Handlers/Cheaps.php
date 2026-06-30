<?php

namespace App\Models\Mutators\Item\Handlers;

use App\Models\Adaptors\Values\ClearDashes;
use App\Models\Item;
use App\Models\Mutators\Item\Handlers\Interfaces\Handlable;
use App\Repositories\ItemRepository;

class Cheaps
{
    public static function handle($item): mixed
    {
        $cheapsIds = $item->cheaps()->pluck('id_1c')->toArray();

        return app(ItemRepository::class)
                    ->catalogue(Item::query())
                    ->whereIn('items.id_1c', $cheapsIds)->get();
    }
}
