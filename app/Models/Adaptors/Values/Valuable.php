<?php

namespace App\Models\Adaptors\Values;

interface Valuable
{
    public function __invoke(mixed $value, mixed $default = null): ?string;
}
