<?php

namespace App\Comparators;

use App\Comparators\Interfaces\CompositeComparable;

/**
 * Логическое И
 */
class Also implements CompositeComparable
{
    protected array $comparators = [];

    public function __construct(...$comparators)
    {
        $this->comparators = $comparators;
    }

    public function compare(mixed $data = null): bool
    {
        foreach ($this->comparators as $comparator) {
            if (!$comparator->compare()) {
                return false;
            }
        }
        return true;
    }
}
