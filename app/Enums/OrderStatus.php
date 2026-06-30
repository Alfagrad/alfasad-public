<?php

namespace App\Enums;

enum OrderStatus: string
{
    case ItemLessMin = 'ItemLessMin';
    case OrderLessMin = 'OrderLessMin';



    public function message(): string
    {
        return match ($this) {
            OrderStatus::ItemLessMin => 'Стоимость одной из позиций менее ' . config('settings.min_cart_to_order') . ' руб.',
            OrderStatus::OrderLessMin => 'Стоимость заказа менее ' . config('settings.min_price_to_order') . ' руб.',
        };
    }
}
