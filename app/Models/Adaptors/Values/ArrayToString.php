<?php

namespace App\Models\Adaptors\Values;

class ArrayToString implements Valuable
{

    public function __invoke(mixed $value, mixed $default = null): ?string
    {
        return is_array($value) ? $default : $value;
    }
}
