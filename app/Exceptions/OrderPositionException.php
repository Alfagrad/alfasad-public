<?php

namespace App\Exceptions;

class OrderPositionException extends BaseException
{
    public function __construct()
    {
        parent::__construct($this->baseStatusCode(), 'В заказе присутствуют позиции стоимость которых менее ' . config('settings.min_cart_to_order') . ' руб.');
    }
}
