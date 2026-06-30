<?php

namespace App\Actions\Discounts;

use App\Models\Contracts\Discountable;
use App\Models\Item;
use Illuminate\Support\Collection;

abstract class BaseDiscount
{

    protected Discountable $discountableModel;
    protected Item $item;
    protected float $discount = 0;

    public function __construct(Discountable $discountableModel, Item $item)
    {
        $this->discountableModel = $discountableModel;
        $this->item = $item;
    }

    public function calculate(float $price): float
    {
        $this->discount = $this->condition()
            ? $this->calculateDiscount($price)
            : $this->discount;

        return percent($price, $this->discount);
    }
    public abstract function calculateDiscount(): float;

    public function condition(): bool
    {
        return true;
    }

    public function getDiscount(): float
    {
        return $this->discount;
    }

}
