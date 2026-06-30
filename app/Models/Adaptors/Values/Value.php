<?php

namespace App\Models\Adaptors\Values;

class Value
{

    public function __invoke(Checkable|Valuable $value, ...$data): array|string
    {
        return $value(...$data);
    }
}
