<?php

namespace App\Comparators\Interfaces;

interface SpecifyComparable extends Comparable
{
    public function __construct(mixed $data = null);
}
