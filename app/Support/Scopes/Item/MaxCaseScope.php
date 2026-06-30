<?php

namespace App\Support\Scopes\Item;

use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class MaxCaseScope
{
    public function __invoke(Builder $query, string $alias, string $caseKey, string $caseValue, string $valueKey, ?string $column): Builder
    {
        $column ??= $caseValue;
        $case = sprintf("MAX(CASE WHEN %s.%s = '%s' THEN %s.%s END) AS `%s`", $alias, $caseKey, $caseValue, $alias, $valueKey, $column);
        return $query->addSelect(DB::raw($case));
    }
}
