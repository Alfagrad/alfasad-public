<?php

namespace App\Enums;

use App\Enums\Interfaces\HasTableMetas;

enum  Prices: int implements HasTableMetas
{
    // case norm_hour = 11;
    // case price_min_rub = 7;
    // case price_min_usd = 8;
    // case price_mr_rub = 5;
    // case price_mr_rub_sale = 9;
    // case price_mr_usd = 6;
    // case price_mr_usd_sale = 10;
    // case price_rub = 1;
    // case price_rub_a = 15;
    // case price_rub_b = 16;
    // case price_rub_c = 17;
    // case price_rub_sale = 2;
    case price_usd = 3;
    // case price_usd_a = 12;
    // case price_usd_b = 13;
    // case price_usd_c = 14;
    // case price_usd_sale = 4;

    public static function foreignPivotField(): string
    {
        return 'price_id';
    }

    public static function pivotField(): string
    {
        return 'value';
    }

    public static function pivotTable(): string
    {
        return 'item_price';
    }
}
