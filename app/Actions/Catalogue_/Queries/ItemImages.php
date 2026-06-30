<?php

namespace App\Actions\Catalogue\Queries;

use App\Actions\Catalogue\Interfaces\Queryable;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ItemImages implements Queryable
{
    public function __invoke(array|Collection $uuids): Builder
    {
        return DB::table('item_images')
            ->whereIn('item_uuid', $uuids)
            ->select('item_uuid', 'image', 'image_mid', 'image_sm')
            ->orderBy('image')
            ->take(1);
    }
}
