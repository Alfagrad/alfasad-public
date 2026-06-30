<?php

namespace App\Models\Adaptors\Values;

class ClearDashes implements Valuable
{

    public function __invoke(mixed $value, mixed $default = null): string
    {
        return (int)str_replace('-', '', $value);
    }
}
