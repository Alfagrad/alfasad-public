<?php

namespace App\Comparators\Interfaces;

interface CompositeComparable extends Comparable
{
    public function __construct(...$comparators);
}
