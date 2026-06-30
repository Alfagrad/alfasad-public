<?php

namespace App\Enums;

use App\Enums\Interfaces\CanFilter;
use App\Enums\Interfaces\HasTableMetas;
use App\Enums\Traits\CanFilterByCases;
use App\Enums\Traits\CanMakeToScopeData;

enum  Attributes: int implements CanFilter, HasTableMetas
{

    use CanFilterByCases;
    use CanMakeToScopeData;

    case blocked_7150 = 11;
    case date_new_item = 7;
    case description = 12;
    case in_archive = 3;
    case in_price = 2;
    case individual_packaging = 10;
    case is_adjustable = 4;
    case is_component = 5;
    case is_hide = 1;
    case is_importer = 9;
    case is_new_item = 6;
    case is_spec_price = 8;
    case quality = 13;
    case quantity_step = 14;

    public static function foreignPivotField(): string
    {
        return 'attribute_id';
    }

    public static function pivotField(): string
    {
        return 'value';
    }

    public static function pivotTable(): string
    {
        return 'attribute_item';
    }
}
