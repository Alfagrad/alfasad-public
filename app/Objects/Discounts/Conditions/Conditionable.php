<?php

namespace App\Objects\Discounts\Conditions;

use App\Models\DiscountCondition;

interface Conditionable
{

    public function __invoke(mixed $comparable, ?DiscountCondition $condition): bool;

    public function dbKey(): string;

    public function utKey(): string;
}
