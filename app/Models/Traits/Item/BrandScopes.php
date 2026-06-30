<?php

namespace App\Models\Traits\Item;

use Illuminate\Contracts\Database\Eloquent\Builder;

trait BrandScopes
{

    public function scopeWithBrand(Builder $query, ...$fields): Builder
    {
        $fields = count($fields) <= 0 ? ['name', 'image', 'site'] : $fields;

        foreach ($fields as $field) {
            $query->addSelect(sprintf('brands.%s as brand_%s', $field, $field));
            $query->groupBy('brands.' . $field);
        }

        $query->leftJoin('brands', 'items.brand_uuid', '=', 'brands.uuid');

        return $query;
    }
}
