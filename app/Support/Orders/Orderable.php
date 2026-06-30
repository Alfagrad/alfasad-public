<?php

namespace App\Support\Orders;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface Orderable
{
    public function orders(): LengthAwarePaginator;
    public function orderInfoView(): string;
    public function orderPriceView(): string;
    public function view(): string;
}
