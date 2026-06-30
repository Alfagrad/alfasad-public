<?php

namespace App\Models\Mutators\Item\Handlers;

use App\Models\Adaptors\Values\ClearDashes;
use App\Models\Item;
use App\Models\Mutators\Item\Handlers\Interfaces\Handlable;
use App\Repositories\ItemRepository;

class DontForgetBuy
{
    public static function handle($item): mixed
    {
        $dontForgetBuy = explode(',', $item?->forget_buy ?? '');
        $dontForgetBuy = array_map(fn(string $code): string => app(ClearDashes::class)($code), $dontForgetBuy);
        return app(ItemRepository::class)->catalogue(Item::query())->whereIn('items.id_1c', $dontForgetBuy)->get();
    }
}
