<?php

namespace App\Models\Adaptors\Values;

interface Checkable
{
    public function __invoke(mixed $data, mixed $cheackable, bool $allow = true): bool;
}
