<?php

namespace App\Actions;

use App\Actions\Discounts\AgreementDiscount;
use App\Actions\Discounts\DiscountValueDiscount;
use App\Models\Agreement;
use App\Models\Discount;
use App\Models\DiscountValue;
use App\Models\Item;
use Illuminate\Support\Collection;

class ItemOrderPriceCalculator
{

    private Collection $discounts;
    private Item $item;

    public function __construct(Item $item)
    {
        $this->discounts = collect();
        $this->item = $item;
    }

    public function agreement(?Agreement $agreement): self
    {
        if($agreement){
            $this->discounts->prepend(new AgreementDiscount($agreement, $this->item));
        }
        return $this;
    }

    public function discountValue(?DiscountValue $discounts = null): self
    {
        $this->discounts->push(new DiscountValueDiscount($discounts, $this->item));
        return $this;
    }

    public function calculate(Item $item): float
    {
        $price = $this->item->price_rub;

        /** @var  $discount AgreementDiscount */
        foreach ($this->discounts as $discount){
            $price = $discount->calculate($price);
        }

        return $price;
    }

    public function getDiscount(): float
    {
        return $this->discounts->sum->getDiscount();
    }

}
