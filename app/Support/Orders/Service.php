<?php

namespace App\Support\Orders;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class Service implements Orderable
{
    public function orders(): LengthAwarePaginator
    {
        return profile()->orders()->with('items')->orderBy('id', 'desc')->paginate(10);
    }

    public function orderInfoView(): string
    {
        return 'profile.orders-blocks.order-info-service';
    }

    public function orderPriceView(): string
    {
        return 'profile.orders-blocks.order-price-service';
    }

    public function view(): string
    {
        return 'profile.orders';
    }
}
