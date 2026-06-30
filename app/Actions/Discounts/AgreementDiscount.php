<?php

namespace App\Actions\Discounts;

use App\Models\Agreement;
use App\Models\Item;

/** @property Agreement $discountableModel */

class AgreementDiscount extends BaseDiscount
{

    public function calculateDiscount(): float
    {
        return $this->discountableModel->formula;
    }

    public function condition(): bool
    {
        return !$this->item->is_adjustable;
    }
}
