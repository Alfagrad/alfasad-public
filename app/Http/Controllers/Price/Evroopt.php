<?php

namespace App\Http\Controllers\Price;

use App\Http\Controllers\Price\Google;

class Evroopt extends Google
{

    protected int $minAmount = 2;

    public function __invoke()
    {
        $items = $this->items();
        $items = $this->itemsToPrice($items);
        $this->send($items);
    }
}
