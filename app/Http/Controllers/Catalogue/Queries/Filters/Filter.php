<?php

namespace App\Http\Controllers\Catalogue\Queries\Filters;

use Illuminate\Contracts\Database\Eloquent\Builder;

abstract class Filter
{

    public static function make(string $name): Filterable
    {
        $class = __NAMESPACE__ . '\\' . ucfirst(strtolower($name));
        if (!class_exists($class)) {
            return new Dummy;
        }
        return new $class;
    }

    public static function filter(Builder $builder, array $filters = []): Builder
    {
        foreach ($filters as $filter => $value) {
            if (empty($value)) {
                continue;
            }
            $filter = self::make($filter);
            $builder = $filter($builder, $value);
        }
        return $builder;
    }
}
