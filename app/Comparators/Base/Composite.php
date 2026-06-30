<?php

namespace App\Comparators\Base;

use App\Comparators\Interfaces\CompositeComparable;

abstract class Composite implements CompositeComparable
{
    protected array $comparators = [];

    public function __construct(...$comparators)
    {
        $this->comparators = $comparators;
    }
}
