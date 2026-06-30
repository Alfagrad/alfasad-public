<?php

namespace App\Models\Adaptors\Values;

class Boolean implements Valuable
{

    public function __invoke(mixed $value, mixed $default = null): string
    {
        return $value == 'true' ? '1' : '0';
    }
}
