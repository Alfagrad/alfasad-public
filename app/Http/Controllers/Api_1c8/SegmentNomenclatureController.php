<?php

namespace App\Http\Controllers\Api_1c8;

use App\Models\Adaptors\V2\SegmentAdaptor;
use App\Models\Item;
use App\Models\SegmentNomenclature;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class SegmentNomenclatureController extends BaseController
{
    public function createOrUpdate(Request $request, Item $item, SegmentAdaptor $adaptor, SegmentNomenclature $segmentNomenclature): Response
    {
        $xml = $request->xml;
        $xml = $adaptor->__invoke($xml);

        $items = data_get($xml, 'products.product.*.uuid', []);
        $existedItems = $item->select('uuid')->whereIn('uuid', $items)->pluck('uuid');

        $segmentNomenclature = $segmentNomenclature->updateOrCreate(['uuid' => $xml['uuid']], $xml);
        $segmentNomenclature->items()->sync($existedItems);

        return response('Сегмент номенклатуры обновлен');
    }
}
