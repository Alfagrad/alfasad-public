<?php

namespace App\Actions;

use App\Models\Agreement;
use App\Models\Cart;
use App\Models\DiscountValue;
use App\Models\Item;
use Illuminate\Support\Collection;

class ItemPriceCalculator
{

    private ?Agreement $agreementType = null;
    private ?DiscountValue $discountValue = null;

    private float $discount = 0;

    public function agreement(?Agreement $agreementType = null): self
    {
        $this->agreementType = $agreementType;
        return $this;
    }

    public function discount(?DiscountValue $discountValue = null): self
    {
        $this->discountValue = $discountValue;
        return $this;
    }

    public function calculate(Item $item): float
    {
        $price = $item->price_rub;
        if(!app(IsItemCanDiscount::class)->__invoke($item)){
            return $price;
        }
        $discounts = [];
        $this->discount = $this->discountValue ? $this->discountValue->value : $this->calculateDiscount($item);
        $price = $this->discount < 0 ? percent($price, $this->discount) : $price;

        $price = percent($price, $this->agreementType?->formula ?? 0);
        return $price;
    }

    public function getDiscount(): float
    {
        return $this->discount;
    }

    private function calculateDiscount(Item $item): float
    {
        $discountValues = $item->discount_values;
        if($discountValues->count() <= 0){
            return 0;
        }
        $value = $discountValues
            ->filter(fn(DiscountValue $discountValue) => $discountValue->condition <= $item->pivot->count)
            ->min('value');
        return $value;
    }

}
