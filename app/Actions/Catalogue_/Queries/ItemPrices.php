<?php

namespace App\Actions\Catalogue\Queries;

use App\Actions\Catalogue\Interfaces\Queryable;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ItemPrices implements Queryable
{
    public function __invoke(array|Collection $uuids): Builder
    {
        return DB::table('item_price')
            ->join('prices', 'prices.id', '=', 'item_price.price_id')
            ->whereIn('item_uuid', $uuids)
            ->select('item_uuid', 'prices.slug', 'value');
    }
}
