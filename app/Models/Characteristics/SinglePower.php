<?php

namespace App\Models\Characteristics;

use App\Comparators\Interfaces\Comparable;
use App\Comparators\Yes;
use App\Models\Characteristics\Interfaces\Comparatorable;
use App\Models\Characteristics\Interfaces\Uuidable;

class SinglePower extends Characteristic implements Comparatorable, Uuidable
{

    public function uuid(): string
    {
        return '5536c069-4030-11ef-bca8-000c29350c64';
    }

    public function comparator(): Comparable
    {
        return new Yes();
    }
}
