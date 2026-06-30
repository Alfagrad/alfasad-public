<?php

namespace App\Comparators;

use App\Comparators\Interfaces\CompositeComparable;

class Either implements CompositeComparable
{
    public function __construct(private ...$comparators) {}

    public function compare(): bool
    {
        foreach ($this->comparators as $comparator) {
            if ($comparator->compare()) {
                return true;
            }
        }
        return false;
    }
}
