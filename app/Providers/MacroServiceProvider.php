<?php

namespace App\Providers;

use App\Enums\Interfaces\HasTableMetas;
use App\Models\Model;
use Illuminate\Database\Eloquent\Model as EloquentModel;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Database\Query\JoinClause;
// use Illuminate\Database\Query\Builder;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\ComponentAttributeBag;

class MacroServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {

        BelongsToMany::macro('activeDate', function (string $startKey = 'date_start', string $endKey = 'date_end'): BelongsToMany {
            $name = fn(string $key): string => $this->table . '.' . $key;
            return $this
                ->where(fn(Builder $q): Builder => $q->whereNull($name($startKey))->orWhere($name($startKey), '<=', date('Y-m-d')))
                ->where(fn(Builder $q): Builder => $q->whereNull($name($endKey))->orWhere($name($endKey), '>', date('Y-m-d')));
        });

        Collection::macro('after', function (string $keyAfter, array $dataToInsert): Collection {
            $index = $this->keys()->search($keyAfter);
            // dd($this->slice(0, $index + 1)->merge(collect($dataToInsert))->merge($this->slice($index + 1)));
            return $this->slice(0, $index + 1)->merge(collect($dataToInsert))->merge($this->slice($index + 1));
        });

        Collection::macro('loadRaw', function (string $relation, array $select, ?callable $subQuery = null): Collection {

            if ($this->count() <= 0) {
                return $this;
            }

            $instance = $this->first()->$relation();
            $relationQuery = $instance->getQuery()->getQuery();
            $uuids = $this->pluck(method_exists($instance, 'getLocalKeyName') ? $instance->getLocalKeyName() : 'uuid')->all();

            dd($instance);

            // dd(DB::table($instance->getQuery()->getQuery()->from)
            //     ->whereIn($instance->getOwnerKeyName(), $uuids)
            //     ->select($select)->toRawSql());


            $query = match (true) {
                $instance instanceof BelongsToMany => DB::table($instance->getTable())
                    ->join($instance->getRelationName(), $instance->getRelationName() . '.' . $instance->getRelatedKeyName(), '=', $instance->getTable() . '.' . $instance->getRelatedPivotKeyName())
                    ->whereIn($instance->getForeignPivotKeyName(), $uuids)
                    ->select($select),
                // $instance instanceof HasMany => DB::table($instance->getQuery()->getQuery()->from)
                //     ->whereIn($instance->getForeignKeyName(), $uuids)
                //     ->select($select),
                default => DB::table($relationQuery->from)
                    ->whereIn($instance->getForeignKeyName(), $uuids)
                    ->select($select)
            };

            foreach ($relationQuery->wheres as $index => $condition) {
                if ($condition['type'] === 'Basic') {
                    // Если тип Basic, применяем where с оператором
                    if ($index === 0) {
                        // Для первого условия используем where
                        $query->where($condition['column'], $condition['operator'], $condition['value']);
                    } else {
                        // Для следующих условий учитываем 'boolean' (and / or)
                        $method = ($condition['boolean'] === 'or') ? 'orWhere' : 'where';
                        $query->$method($condition['column'], $condition['operator'], $condition['value']);
                    }
                } elseif ($condition['type'] === 'NotNull') {
                    // Если тип NotNull, применяем whereNotNull
                    if ($index === 0) {
                        $query->whereNotNull($condition['column']);
                    } else {
                        $method = ($condition['boolean'] === 'or') ? 'orWhereNotNull' : 'whereNotNull';
                        $query->$method($condition['column']);
                    }
                }
            }

            // dd($query->toRawSql());

            // if ($instance instanceof BelongsToMany) {
            //     $query = DB::table($instance->getTable())
            //         ->join($instance->getRelationName(), $instance->getRelationName() . '.' . $instance->getRelatedKeyName(), '=', $instance->getTable() . '.' . $instance->getRelatedPivotKeyName())
            //         ->whereIn($instance->getForeignPivotKeyName(), $uuids)
            //         ->select($select);
            // } else {
            //     $query =  DB::table($instance->getQuery()->getQuery()->from)
            //         ->whereIn($instance->getForeignKeyName(), $uuids)
            //         ->select($select);
            // }

            if ($subQuery) {
                $query = $subQuery($query);
            }

            $this->each(fn($item) => $item->setRelation($relation, $query->get()->mapInto(Collection::class)));

            return $this;
        });

        Collection::macro('onlyFrom', function (string $keyIn, array $keysToSearch): Collection {
            $collect = $this->sortByArray(...func_get_args());
            $keysToSearch = array_intersect($keysToSearch, $collect->pluck($keyIn)->all());
            return $collect->filter(fn($val, string $key): bool => $val && in_array($key, $keysToSearch));


            $collect = $this->keyBy($keyIn);
            $keysToSearch = array_intersect($keysToSearch, $collect->keys()->all());
            return collect($keysToSearch)->flip()->merge($collect)->filter(fn($val, string $key): bool => $val && in_array($key, $keysToSearch));
        });

        Collection::macro('sortByArray', function (string $keyBySort, array $keysToSort): Collection {
            $collect = $this->keyBy($keyBySort);
            return collect($keysToSort)->flip()->merge($collect);
        });

        Collection::macro('wherePivot', function (string $pivotKey, null|string $operator = null, float|null|string $value = null): Collection {
            $pivotKeys = explode('.', $pivotKey);
            $relationName = $pivotKeys[0];
            $relatedKey = $pivotKeys[1];
            $pivotField = $pivotKeys[2] ?? 'value';

            [$operator, $value] = app(Model::class)->getOperatorAndValue($operator, $value);

            // if (isMe()) {
            // dd($operator, $value, $pivotKey);
            // }

            $pivotCompare = fn(?string $pivot, float|string $value): bool => match ($operator) {
                '=' => $pivot == $value,
                '>' => $pivot > $value,
                '>=' => $pivot >= $value,
                '<' => $pivot < $value,
                '<=' => $pivot <= $value,
                '!=' => $pivot != $value,
            };

            $filter = function (EloquentModel $model) use ($relationName, $relatedKey, $pivotCompare, $pivotField, $operator, $value): bool {
                // $collect = $model->$relationName->where('slug', $relatedKey);
                $relatedModel = $model->$relationName->where('slug', $relatedKey)->first();
                // dd($model, $relatedModel, $relatedKey);
                // $compareResult = $collect->contains(fn(EloquentModel $relation): bool => $pivotCompare($relation->pivot->$pivotField, $value));
                $compareResult = $pivotCompare($relatedModel?->pivot->$pivotField, $value);
                if (($value == 0 && $operator == '=') || $operator == '!=') {
                    // dd($model, $relationName, $relatedKey, $collect, $collect->doesntContain($pivotField),  $compareResult, $collect->doesntContain($pivotField) || $compareResult);
                    return !$relatedModel || $compareResult;
                } else {
                    return $compareResult;
                }
            };

            $collect = $this->filter($filter);

            return $collect;
        });

        Collection::macro('wherePivots', function (string $pivotKey, null|string $operator = null, float|null|string $value = null): Collection {
            $pivotKeys = explode('.', $pivotKey);
            $relationName = $pivotKeys[0];
            $relatedKey = $pivotKeys[1];
            $pivotField = $pivotKeys[2] ?? 'value';

            [$operator, $value] = app(Model::class)->getOperatorAndValue($operator, $value);

            $pivotCompare = fn(string $pivot, float|string $value): bool => match ($operator) {
                '=' => $pivot == $value,
                '>' => $pivot > $value,
                '>=' => $pivot >= $value,
                '<' => $pivot < $value,
                '<=' => $pivot <= $value,
            };

            $collect = $this->filter(
                fn(EloquentModel $model): bool => $model->$relationName->where('slug', $relatedKey)->contains(fn(EloquentModel $relation): bool => $pivotCompare($relation->pivot->$pivotField, $value))
                // fn (EloquentModel $model): bool => $model->$relationName->contains(fn (EloquentModel $relation): bool => $pivotCompare($relation->pivot->$pivotField, $value))
            );

            return $collect;
        });

        Collection::macro('load', function (string $relation, string $key, string $relatedKey, callable $callback = null): Collection {
            if (!($model = $this->first())) {
                return $this;
            }

            // Получаем связанные модели
            $relatedModels = $model->$relation()->getModel()->whereIn($relatedKey, $this->pluck($key)->all());
            if ($callback) {
                $relatedModels = $callback($relatedModels);
            }
            $relatedModels = $relatedModels->get()->groupBy($relatedKey);

            // Устанавливаем отношения
            $result = $this->map(fn(EloquentModel $item): EloquentModel => $item->setRelation($relation, $relatedModels->get($item->$key, collect())));

            return $result;
        });

        FilesystemAdapter::macro('compare', function (string $first, string $second): bool {
            return $this->exists($first)
                && $this->exists($second)
                && hash_file('sha256', $this->path($first)) ===  hash_file('sha256', $this->path($second));
        });

        ComponentAttributeBag::macro('hasProperty', function (string $style): bool {
            $search = fn(array $classes): bool  => str($this->get('class', ''))->startsWith($classes);
            return match (true) {
                $style == 'display' => $search(['grid', 'flex', 'block', 'hidden', 'inline', 'inline-block', 'contents', 'table']),
                $style == 'padding' => $search(['p-', 'px-', 'py-', 'pb-', 'pl-', 'pr-', 'pt-', '-p-', '-px-', '-py-', '-pb-', '-pl-', '-pr-', '-pt-']),
                default => false
            };
        });

        QueryBuilder::macro('jsonSubselect', function (
            string $table,
            string $foreignColumn,
            string $localColumn,
            array $fields,
            ?string $alias = null,
            string $join = '',
            string $where = ''
        ) {
            $alias = $alias ?? $table . '_json';

            $jsonParts = collect($fields)
                ->map(fn($field) => "'$field', {$table}.{$field}")
                ->implode(', ');

            $jsonParts = collect($fields)
                ->map(function ($field) {
                    if (str_contains($field, ' as ')) {
                        // Пример: 'characteristics.name as name' → "'name', characteristics.name"
                        [$raw, $as] = explode(' as ', $field);
                        return "'$as', $raw";
                    }

                    // Пример: 'value' → "'value', $fromTable.value"
                    return "'$field', $field";
                })
                ->implode(', ');

            $subquery = "(
                SELECT JSON_ARRAYAGG(JSON_OBJECT($jsonParts))
                FROM $table
                $join
                WHERE $table.$foreignColumn = $localColumn $where
            ) as $alias";

            return DB::raw($subquery);
        });

        Builder::macro('joinManyToMany', function (HasTableMetas $enum): void {
            $alias = sprintf('%s_%s', $enum::pivotTable(), $enum->name);
            $this->leftJoin(sprintf('%s as %s', $enum::pivotTable(), $alias), fn(JoinClause $join): JoinClause =>
            $join->on('items.uuid', '=', $alias . '.item_uuid')
                ->where(sprintf('%s.%s', $alias, $enum::foreignPivotField()), '=', $enum->value))
                ->addSelect(sprintf('%s.%s as %s', $alias, $enum::pivotField(), $enum->name));
        });

        Builder::macro('joinOneToMany', function (string $table, array $select, string $foreign = 'item_uuid'): Builder {
            $select = array_map(fn(string $item): string => sprintf('%s.%s', $table, $item), $select);
            $this->join($table, sprintf('%s.%s', $table, $foreign), '=', 'items.uuid')->addSelect($select);
            return $this;
        });

        Builder::macro('orderByArray', function (string $key, array|Collection $data): Builder {
            $data = collect($data)->map(fn($d) => "'$d'")->implode(',');
            return $this->orderByRaw(sprintf('FIELD(%s, %s)', $key, $data));
            // return $this->orderByRaw('FIELD(uuid, ' . collect($uuids)->map(fn($u) => "'$u'")->implode(',') . ')')
        });


        // Builder::macro('whereHasPivot', function (string $relationName, string $relatedKey, null|string $operator = null, float|null|string $value = null, string $relatedColumn = 'slug', string $pivotKey = 'value'): Builder {
        //     [$operator, $value] = app(Model::class)->getOperatorAndValue($operator, $value);
        //     dd($this);
        //     return $this->whereHas(
        //         $relationName,
        //         fn (Builder $query): Builder => $query->where($relatedColumn, $relatedKey)->wherePivot($pivotKey, $operator, $value)
        //     );
        // });


        // Builder::macro('whereDoesntHavePivot', function (string $relationName, string $relatedKey, string $relatedColumn = 'slug', string $pivotKey = 'value'): Builder {
        //     return $this->whereDoesntHave(
        //         $relationName,
        //         fn (Builder $query): Builder => $query->where($relatedColumn, $relatedKey)->wherePivot($pivotKey, $operator, $value)
        //     );
        // });
    }
}
