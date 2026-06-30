<?php

namespace App\Http\Controllers\Item;

use App\Http\Controllers\Controller;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class Mini extends Controller
{

    public function __invoke(int $item, Request $request)
    {
        $select = ['id_1c', 'uuid', 'name'];
        $item = Item::where('id_1c', $item)
            ->select(...$select)
            ->groupBy(...$select)
            ->available()
            ->withCataloguePrices()
            ->withAmounts('amount', 'expected', 'expected_date')
            ->addSelect(DB::table('item_images')->jsonSubselect(
                table: 'item_images',
                foreignColumn: 'item_uuid',
                localColumn: 'items.uuid',
                fields: ['image', 'image_mid', 'image_sm'],
                alias: 'images_json'
            ))
            ->first();

        if (!$item) {
            abort(404);
        }

        return view('item.mini', compact('item'));
    }
}
