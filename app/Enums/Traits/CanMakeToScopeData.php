<?php

namespace App\Enums\Traits;

trait CanMakeToScopeData
{
    public function toScope(): array
    {
        return [
            self::pivotTable(),
            self::foreignPivotField(),
            $this->value,
            self::pivotField(),
            $this->name
        ];
    }
}
