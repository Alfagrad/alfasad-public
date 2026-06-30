<?php

namespace App\Models\Traits\Item;

use App\Enums\TypesPrice;
use App\Support\Scopes\Item\WithPriceScope;
use App\Support\ValueObjects\PriceTypeValueObject;
use Illuminate\Contracts\Database\Eloquent\Builder;

trait PriceScopes
{

    public function scopeWithCataloguePrices(Builder $query): Builder
    {
        return $query->withPriceOpt()
            ->withPriceOptD()
            ->withPriceOptUndiscounted()
            ->withPriceMr()
            ->withPriceMrUndiscounted();
    }

    public function scopeWithPricePrices(Builder $query): Builder
    {
        return $query->withPriceOptUndiscounted()
            ->withPriceOpt()
            ->withPriceMr();
    }

    /** Без НДС */
    public function scopeWithPriceOptRaw(Builder $query, string $alias = 'price_opt_raw'): Builder
    {
        return $query->withPriceOpt($alias);
    }

    public function scopeWithPriceOpt(Builder $query, string $alias = 'price_opt'): Builder
    {
        return $query->withPrice($alias, PriceTypeValueObject::default());
    }

    public function scopeWithPriceOptD(Builder $query, string $alias = 'price_opt_d'): Builder
    {
        return $query->withPrice($alias, TypesPrice::D->value);
    }

    public function scopeWithPriceOptUndiscounted(Builder $query, string $alias = 'price_opt_undiscounted'): Builder
    {
        return $query->withPriceOpt($alias);
    }

    public function scopeWithPriceMr(Builder $query, string $alias = 'price_mr'): Builder
    {
        return $query->withPrice($alias, TypesPrice::MRC->value);
    }

    public function scopeWithPriceMrUndiscounted(Builder $query, string $alias = 'price_mr_undiscounted'): Builder
    {
        return $query->withPriceMr($alias);
    }

    public function scopeWithPrice(Builder $query, string $alias, string $priceTypeUuid): Builder
    {
        return (new WithPriceScope($alias, $priceTypeUuid))->__invoke($query);
    }
}
