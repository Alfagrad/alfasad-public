<?php

namespace App\Actions;

use App\Models\Item;
use Illuminate\Support\Facades\DB;

class UpdateCartItemPrices
{

    /** Обновляет цены для миникорзины */
    public static function handler(int $cartId): void
    {
        $cartItems = DB::table('cart_item')
            ->select('item_uuid')
            ->where('cart_id', $cartId)
            ->get();

        $items = Item::query()
            ->select('uuid')
            ->withDiscounts()
            ->withPriceOpt()
            ->whereIn('uuid', $cartItems->pluck('item_uuid'))
            ->get()
            ->map(fn(Item $item): array => [
                'cart_id' => $cartId,
                'item_uuid' => $item->uuid,
                'price' => $item->price_opt,
            ])
            ->all();

        DB::table('cart_item')
            ->upsert($items, ['cart_id', 'item_uuid'], ['price']);
    }
}
