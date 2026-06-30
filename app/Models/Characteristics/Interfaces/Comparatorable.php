<?php

namespace App\Models\Characteristics\Interfaces;

use App\Comparators\Interfaces\Comparable;

interface Comparatorable
{
    public function comparator(): Comparable;
}
