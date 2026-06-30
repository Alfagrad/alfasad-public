<?php

namespace App\Observers;

use App\Exceptions\OrderPositionException;
use App\Exceptions\OrderSumException;
use App\Models\Order;

class OrderObserver
{
    public function creating(Order $order): void
    {
        user()->can('create', $order);
        // logger($order->items->filter->is_less_min->pluck('id_1c')->all());
        if (profile()->role->isClient()) {
            throw_if($order->items->filter->is_less_min->count() > 0, OrderPositionException::class);
            throw_if($order->items->sum('item_sum_price') < config('settings.min_price_to_order'), OrderSumException::class);
        }
    }

    public function created(Order $order): void
    {
        //
    }

    /**
     * Handle the Order "updated" event.
     */
    public function updated(Order $order): void
    {
        //
    }

    /**
     * Handle the Order "deleted" event.
     */
    public function deleted(Order $order): void
    {
        //
    }

    /**
     * Handle the Order "restored" event.
     */
    public function restored(Order $order): void
    {
        //
    }

    /**
     * Handle the Order "force deleted" event.
     */
    public function forceDeleted(Order $order): void
    {
        //
    }
}
