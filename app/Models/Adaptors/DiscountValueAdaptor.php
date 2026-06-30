<?php

namespace App\Models\Adaptors;

class DiscountValueAdaptor extends Adaptor
{

    public function __construct(array $data)
    {
        parent::__construct($data);
    }

    protected function modify(array $data): array
    {
        $discountValues = [];

        foreach (array_wrap_if_single(data_get($data, 'discounts.discount', [])) as $discountValue) {
            $discountValue = array_filter($discountValue, fn(mixed $value): bool => is_numeric($value) ? true : count(array_filter([$value])) > 0);

            $discountValues[] = [$data['uuid'] => $discountValue];
        };

        $discountValues = array_map('array_filter', $discountValues);
        $discountValues = array_filter($discountValues);

        return $discountValues;
    }
}
