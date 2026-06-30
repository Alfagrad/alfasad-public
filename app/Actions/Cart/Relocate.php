<?php

namespace App\Actions\Cart;

use App\Models\Cart;
use App\Models\Item;
use Illuminate\Support\Facades\DB;

class Relocate
{

    public function copy(array $selectedItemsUuids, Cart $sourceCart, Cart $targetCart): bool
    {
        $relocatedCount = $this->relocate(...func_get_args());

        return $relocatedCount;
    }

    public function move(array $selectedItemsUuids, Cart $sourceCart, Cart $targetCart): bool
    {
        $relocatedCount = $this->relocate(...func_get_args());

        $sourceCart->items()->detach($selectedItemsUuids);

        return $relocatedCount;

    }

    private function relocate(array $selectedItemsUuids, Cart $sourceCart, Cart $targetCart): bool
    {
        if(count($selectedItemsUuids) <= 0){
            return 0;
        }

        $targetCartItems = $targetCart->items()->whereIn('item_uuid', $selectedItemsUuids)->get()->map->pivot->keyBy('item_uuid');
        $sourceCartItems = $sourceCart->items()->whereIn('item_uuid', $selectedItemsUuids)->get()
            ->mapWithKeys(fn(Item $item): array => [$item->uuid => ['count' => $item->pivot->count + (int)$targetCartItems->get($item->uuid)?->count]]);

        $synced = $targetCart->items()->syncWithoutDetaching($sourceCartItems);

        return isSynced($synced);

    }

}
