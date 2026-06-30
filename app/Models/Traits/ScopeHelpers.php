<?php

namespace App\Models\Traits;

trait ScopeHelpers
{

    public function getScopeOperatorAndValue(int|null|string $operator = null, int|null|string $value = null): array
    {
        if (in_array($operator, ['!=', '=', '<>', '>', '>=', '<', '<='])) {
            $value ??= 1;
        } else {
            $value = $operator ?? 1;
            $operator = '=';
        }
        return [$operator, $value];
    }

    public function getScopePivotTableWithColumn(string $relation, string $pivotColumn = 'value'): string
    {
        return sprintf('%s_%s.%s', (string)str($relation)->singular(), strtolower(class_basename($this)), $pivotColumn);
    }

    public function getScopeRelatedTableWithColumn(string $relation, string $relatedColumn = 'slug'): string
    {
        return sprintf('%s.%s', (string)str($relation)->plural(), $relatedColumn);
    }
}
