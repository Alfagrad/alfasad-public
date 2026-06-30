<?php

namespace App\Actions\Discounts;

use App\Models\Discount;
use App\Models\DiscountValue;

/** @property Discount $discountableModel */

class DiscountValueDiscount extends BaseDiscount
{

    public function calculateDiscount(): float
    {

        if(($discountValues = $this->item->discount_values)->count() <= 0){
            return 0;
        }

        $value = $discountValues
            ->filter(fn(DiscountValue $discountValue) => $discountValue->condition <= $this->item->pivot->count)
            ->min('value');

        return $value;
    }

}
