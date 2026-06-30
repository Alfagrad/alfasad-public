<?php

namespace App\Models\Traits\Item;

use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\DB;

trait DiscountScopes
{

    public function scopeWithDiscounts(Builder $query): Builder
    {
        return $query->with([
            'disc' => fn(BelongsToMany $q) => $q
                ->select('discounts.*')
                ->with(['items' => fn(BelongsToMany $q) => $q->select('items.uuid')])
                ->addSelect(DB::table('discount_conditions')->jsonSubselect(
                    table: 'discount_conditions',
                    foreignColumn: 'discount_uuid',
                    localColumn: 'discounts.uuid',
                    fields: ['segment_partner_uuid', 'one_time_sales_volume'],
                    alias: 'conditions_json'
                ))
                ->addSelect(DB::table('discount_values')->jsonSubselect(
                    table: 'discount_values',
                    foreignColumn: 'discount_uuid',
                    localColumn: 'discounts.uuid',
                    fields: ['price_group_uuid', 'value'],
                    alias: 'values_json'
                ))
        ]);
    }
}
