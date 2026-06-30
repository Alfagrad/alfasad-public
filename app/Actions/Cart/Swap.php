<?php

namespace App\Actions\Cart;

use App\Models\Cart;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class Swap
{

    public function __invoke(Cart $sourceCart, Cart $targetCart): bool
    {
        $sourceItems = $sourceCart->items->map->pivot->keyBy('item_uuid')->map->only('count');
        $targetItems = $targetCart->items->map->pivot->keyBy('item_uuid')->map->only('count');

        DB::beginTransaction();
        $sourceSynced = $sourceCart->items()->sync($targetItems);
        $targetSynced = $targetCart->items()->sync($sourceItems);
        DB::commit();

        return isSynced($sourceSynced) || isSynced($targetSynced);

    }



}
