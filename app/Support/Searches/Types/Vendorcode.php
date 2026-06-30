<?php

namespace App\Support\Searches\Types;

use Illuminate\Contracts\Database\Eloquent\Builder;

class Vendorcode implements Searchable
{
    public static function search(Builder $builder, array $keywords): Builder
    {
        if (count($keywords) === 1) {
            $builder->orWhere('items.vendor_code', $keywords[0]);
        }
        return $builder;
    }
}
