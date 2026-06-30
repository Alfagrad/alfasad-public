<?php

namespace App\Actions;

use App\Models\DiscountValue;
use Illuminate\Support\Collection;

class GetMinDiscountValue
{

    public function __invoke(?Collection $discountValues, int $count): ?DiscountValue
    {
        $discountValues ??= collect();
        return $discountValues->firstWhere('condition', '<=', $count);
    }
}
