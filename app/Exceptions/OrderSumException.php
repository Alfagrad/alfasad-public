<?php

namespace App\Exceptions;

use Symfony\Component\HttpKernel\Exception\HttpException;

class OrderSumException extends BaseException
{

    public function __construct(?int $sum = null)
    {
        $sum ??= config('settings.min_price_to_order');
        parent::__construct($this->baseStatusCode(), 'Суммарная стоимость заказа менее ' . $sum . ' руб.');
    }

    // public function render()
    // {
    //     return view('errors.error');
    //     dd(0);
    // }
}
