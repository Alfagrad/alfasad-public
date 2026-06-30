<?php

namespace App\Support\Order;

use App\Models\Cart;
use App\Models\Order;
use App\Repositories\ItemRepository;

class AttachItems implements Orderable
{
    public function __construct(public readonly Order $order, public readonly int $cart) {}
    public function commit(): mixed
    {
        $items = Cart::findOrFail($this->cart)->items()->select('*')->withCataloguePrices()->get();
        $items = ItemRepository::clarificationPriceGroups($items);
        $items = cartManager()->itemOrders($items)->toArray();

        $this->order->items()->attach($items);

        return $this->order;
    }

    public function rollback(): mixed
    {
        $this->order->items()->detach();
        return $this->order;
    }
}
