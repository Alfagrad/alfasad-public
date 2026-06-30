<div class="order-price">
    товаров <span class="color">{{ $order->items->count() }}</span>,
    на сумму <span class="color">{{ price($order->price) }}</span> руб.
</div>
