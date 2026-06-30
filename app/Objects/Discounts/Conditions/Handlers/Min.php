<?php

namespace App\Objects\Discounts\Conditions\Handlers;

class Min implements Handlable
{

    public function __invoke(array $data): array
    {
        $data = collect($data);
        $min = $data->min('value');
        $data = $data->where('value', $min)->first();
        return $data;
    }
}
