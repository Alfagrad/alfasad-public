<?php

namespace App\Models\Traits\Item;

use App\Enums\Amounts;
use App\Support\Scopes\Item\MaxCaseScope;
use Illuminate\Contracts\Database\Eloquent\Builder;

trait AmountScopes
{

    public function scopeWithAmounts(Builder $query, ...$amountNames): Builder
    {
        $amounts = Amounts::onlyIfNotEmpty(...$amountNames);

        foreach ($amounts as $amount) {
            $query->withAmount($amount);
        }

        $query->leftJoin(Amounts::pivotTable(), 'items.uuid', '=', Amounts::pivotTable() . '.item_uuid');

        return $query;
    }

    public function scopeWithAmount(Builder $query, Amounts $amount): Builder
    {
        return app(MaxCaseScope::class)->__invoke($query, ...($amount->toScope()));
    }
}
