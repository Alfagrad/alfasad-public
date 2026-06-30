<?php

namespace App\Http\Controllers\Catalogue\Queries\Filters;

use Illuminate\Contracts\Database\Eloquent\Builder;

class Mainproductmodel extends Filter implements Filterable
{
    public function __invoke(Builder $builder, string $value): Builder
    {
        return $builder->where('main_product_model', $value);
    }
}