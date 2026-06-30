<?php

namespace App\Models;

use App\Models\Traits\ScopeHelpers;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model as EloquentModel;
use Illuminate\Support\Collection;

class Model extends EloquentModel
{

    use ScopeHelpers;

    protected array $defaults = [];

    public function __get($key)
    {
        return parent::__get($key) ?? $this->defaults[$key] ?? null;
    }

    public function castAttributeManually(string $key, mixed $value)
    {
        if ($key == 'expected_date')
            dd($key, $this->casts);
        if (!array_key_exists($key, $this->casts)) {
            return $value;
        }


        $castType = $this->casts[$key];

        switch ($castType) {
            case 'int':
            case 'integer':
                return (int) $value;
            case 'real':
            case 'float':
            case 'double':
                return (float) $value;
            case 'string':
                return (string) $value;
            case 'bool':
            case 'boolean':
                return (bool) $value;
            case 'object':
                return $this->fromJson($value, true);
            case 'array':
            case 'json':
                return $this->fromJson($value);
            case 'collection':
                return collect($this->fromJson($value));
            case 'date':
                return dd($this->asDate($value));
            case 'datetime':
                return $this->asDateTime($value);
            case 'timestamp':
                return $this->asTimestamp($value);
            default:
                return $value;
        }
    }

    public function scopeW(Builder $query, int|string $key): Builder
    {
        return $query->where('uuid', $key)->orWhere('id_1c', $key);
    }

    /**
     * Выбирает элементы из бызы по массиву или коллекции и возвращает коллекцию
     */
    public function selectIn(array|string $columns, array|Collection $values = null, string $arrayKey = null): Collection
    {
        $columns = (array)$columns;
        $arrayKey = $arrayKey ?? $columns[0];

        $builder = $this->select($columns);

        if (!is_null($values)) {
            $values = collect($values);
            $values = array_is_list($values->all()) ? $values : $values->pluck($arrayKey);
            $builder = $builder->whereIn($columns[0], $values->all());
        }

        return $builder->get();
    }

    /**
     * Выбирает элементы из бызы по массиву или коллекции и возвращает коллекцию ключ => значение
     */
    public function pluck(array|string $columns, array|Collection $values = null, string $arrayKey = null): Collection
    {
        $columns = (array)$columns;
        return $this->selectIn(...func_get_args())->pluck(...$columns);
    }

    public function getOperatorAndValue($operator = null, $value = null): array
    {
        if (in_array($operator, ['!=', '=', '<>', '>', '>=', '<', '<='])) {
            $value ??= 1;
        } else {
            $value = $operator ?? 1;
            $operator = '=';
        }
        return [$operator, $value];
    }


    public function scopeWhereHasPivot(Builder $query, string $relation, string $key, int|null|string $operator = null, int|null|string $value = null, string $relatedColumn = 'slug', string $pivotColumn = 'value'): Builder
    {
        [$operator, $value] = $this->getScopeOperatorAndValue($operator, $value);

        return $query->whereHas(
            $relation,
            fn(Builder $q): Builder => $q
                ->where($this->getScopeRelatedTableWithColumn($relation, $relatedColumn), $key)
                ->where($this->getScopePivotTableWithColumn($relation, $pivotColumn), $operator, $value)
        );
    }

    public function scopeWhereDoesntHavePivot(Builder $query, string $relation, string $key, string $relatedColumn = 'slug'): Builder
    {
        return $query->whereDoesntHave(
            $relation,
            fn(Builder $q): Builder => $q
                ->where($this->getScopeRelatedTableWithColumn($relation, $relatedColumn), $key)
        );
    }


    // protected function scopeWherePivotValueTemp(Builder $query, string $pivotKey, string $operator = '=', int|string $value = 1, string $relatedColumn = 'slug'): Builder
    // {
    //     [$operator, $value] = $this->getOperatorAndValue($operator, $value);

    //     if ($value == 0) {
    //     } else {
    //         $query = $query->whereHas(
    //             $relationName,
    //             fn (Builder $query): Builder =>
    //             $query->where($relatedColumn, $relatedKey)->where($pivotTable, $operator, $value)
    //         );
    //     }

    //     return $query;
    // }

    // protected function scopeWhereDoesntHavePivotTemp(Builder $query, string $pivotKey, string $relatedColumn = 'slug'): Builder
    // {
    //     [$relationName, $relatedKey, $pivotField, $pivotTable] = $this->explodePivotKey($pivotKey);
    //     [$operator, $value] = $this->getOperatorAndValue($operator, $value);
    //     return $query->wherePivotAsd(1)
    //         ->whereDoesntHave($relationName, fn (Builder $query): Builder => $query->where($relatedColumn, $relatedKey))
    //         ->orWhere(fn(Builder $query): Builder => 1);
    // }

    // protected function scopeWhereHasPivotTemp(Builder $query, string $pivotKey,  string $operator = '=', int|string $value = 1, string $relatedColumn = 'slug'): Builder
    // {
    //     [$relationName, $relatedKey, $pivotField, $pivotTable] = $this->explodePivotKey($pivotKey);
    //     [$operator, $value] = $this->getOperatorAndValue($operator, $value);
    //     return $query->whereHas(
    //         $relationName,
    //         fn (Builder $query): Builder => $query->where($relatedColumn, $relatedKey)->where($pivotTable, $operator, $value)
    //     );
    // }

    // private function explodePivotKey(string $pivotKey): array
    // {
    //     $pivotKeys = explode('.', $pivotKey);
    //     $relationName = (string)str($pivotKeys[0])->plural();
    //     $relatedKey = $pivotKeys[1];
    //     $pivotField = $pivotKeys[2] ?? 'value';
    //     $pivotTable = sprintf('%s_%s.%s', (string)str($relationName)->singular(), strtolower(class_basename($this)), $pivotField);

    //     return [$relationName, $relatedKey, $pivotField, $pivotTable];
    // }
}
