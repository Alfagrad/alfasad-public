<?php

namespace App\Objects\Discounts\Conditions;

use App\Models\DiscountCondition;
use App\Objects\Discounts\Conditions\Handlers\Min;

class OneTimeSalesVolume extends Condition implements Conditionable
{

    public function __construct()
    {
        parent::__construct(new Min);
    }

    public function __invoke(mixed $comparable, ?DiscountCondition $condition): bool
    {
        /* Если нет условия на количество */
        if (is_null($condition)) {
            return true;
        }

        /* Проверяем количество */
        return $comparable >= $condition->{$this->dbKey()};
    }

    public function dbKey(): string
    {
        return 'one_time_sales_volume';
    }

    public function utKey(): string
    {
        return 'За разовый объем продаж';
    }
}
