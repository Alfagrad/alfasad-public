<?php

namespace App\Actions\Catalogue\Queries;

use App\Actions\Catalogue\Interfaces\Queryable;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class DiscountValues implements Queryable
{
    public function __invoke(array|Collection $uuids): Builder
    {
        return DB::table('discount_values')
            ->whereIn('discount_uuid', $uuids)
            ->select('discount_uuid', 'price_group_uuid', 'condition', 'value');
    }
}
