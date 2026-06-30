<?php

namespace App\Comparators\Interfaces;

interface Comparable
{

    public function compare(mixed $data = null): bool;
}
