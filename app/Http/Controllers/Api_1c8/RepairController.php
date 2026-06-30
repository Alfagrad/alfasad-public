<?php

namespace App\Http\Controllers\Api_1c8;

use App\Models\Adaptors\V3\RepairAdaptor;
use App\Models\Item;
use App\Models\Repair;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class RepairController extends BaseController
{

    public function createOrUpdate(Request $request): Response
    {
        $xml = $request->xml;

        $itemName = Item::whereUuid($xml['item_uuid'])->value('name');

        $xml['item_name'] = $itemName;

        $xml = RepairAdaptor::repair($xml);

        Repair::updateOrCreate(
            ['id_1c' => $xml['id_1c']],
            $xml
        );

        return response('Ремонт обновлен');
    }
}
