<?php

namespace App\Models\Mutators\Item;

use App\Models\Item;

class CartMutator
{

    public function __construct(private Item $item, private int $count) {}

    public function price(): float
    {
        $price = $this->item->price_opt->price() * $this->count;
        // $price = $this->item->price->opt() * $this->count;
        return $price;
    }

    public function weight(): float
    {
        return $this->item->weight->value * $this->count;
    }
}
