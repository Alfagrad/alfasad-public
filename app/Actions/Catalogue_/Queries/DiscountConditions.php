<?php

namespace App\Actions\Catalogue\Queries;

use App\Actions\Catalogue\Interfaces\Queryable;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class DiscountConditions implements Queryable
{
    public function __invoke(array|Collection $uuids): Builder
    {
        return DB::table('discount_conditions')
            ->whereIn('discount_uuid', $uuids)
            ->select('discount_uuid', 'segment_partner_uuid', 'one_time_sales_volume');
    }
}
