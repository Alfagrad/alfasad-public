<?php

namespace App\Models\Traits\Scopes;

use Illuminate\Database\Eloquent\Builder;

trait HasActiveDateScope
{

    public function scopeActiveDate(Builder $q, string $startKey = 'date_start', string $endKey = 'date_end'): Builder
    {
        $name = fn(string $key): string => $q->getQuery()->from . '.' . $key;
        return $q
            ->where(fn(Builder $q): Builder => $q->whereNull($name($startKey))->orWhere($name($startKey), '<=', date('Y-m-d')))
            ->where(fn(Builder $q): Builder => $q->whereNull($name($endKey))->orWhere($name($endKey), '>', date('Y-m-d')));
    }
}
