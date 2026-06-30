<?php

namespace App\Models\Mutators\Item\Handlers;

use App\Models\Adaptors\Values\ClearDashes;
use App\Models\Item;
use App\Models\Mutators\Item\Handlers\Interfaces\Handlable;
use App\Repositories\ItemRepository;

class BuyWith
{
    public static function handle($item): mixed
    {
        $buyWith = explode(',', $item?->buy_with ?? '');
        $buyWith = array_map(fn(string $code): string => app(ClearDashes::class)($code), $buyWith);

        return app(ItemRepository::class)->catalogue(Item::query())->whereIn('items.id_1c', $buyWith)->orderBy('amount', 'desc')->get();
    }
}
