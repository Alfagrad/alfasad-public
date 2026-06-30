<?php

namespace App\Enums;

use App\Enums\Interfaces\CanFilter;
use App\Enums\Interfaces\HasTableMetas;
use App\Enums\Traits\CanFilterByCases;
use App\Enums\Traits\CanMakeToScopeData;

enum  Amounts: int implements CanFilter, HasTableMetas
{
    use CanFilterByCases;
    use CanMakeToScopeData;

    case amount = 1;
    case expected = 4;
    case expected_date = 5;
    case locked = 3;
    case reserved = 2;

    public static function foreignPivotField(): string
    {
        return 'amount_id';
    }

    public static function pivotField(): string
    {
        return 'value';
    }

    public static function pivotTable(): string
    {
        return 'amount_item';
    }
}
