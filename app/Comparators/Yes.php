<?php

namespace App\Comparators;

use App\Comparators\Interfaces\Referencable;
use App\Comparators\Interfaces\SpecifyComparable;

class Yes implements SpecifyComparable, Referencable
{

    public function __construct(private mixed $data = null) {}

    public function compare(mixed $data = null): bool
    {
        return mb_strtolower($data ?? $this->data) === mb_strtolower($this->reference());
    }

    public function reference(): string
    {
        return 'Да';
    }
}
