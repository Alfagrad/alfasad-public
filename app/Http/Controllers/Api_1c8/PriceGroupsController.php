<?php

namespace App\Http\Controllers\Api_1c8;

use App\Http\Controllers\Api_1c8\Traits\Delete;
use App\Http\Controllers\Controller;
use App\Models\Adaptors\V2\PriceGroupAdaptor;
use App\Models\PriceGroup;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PriceGroupsController extends Controller
{

    use Delete;

    protected string $model = PriceGroup::class;

    public function createOrUpdate(Request $request, PriceGroupAdaptor $priceGroupAdaptor, PriceGroup $priceGroup): Response
    {
        $xml  = $request->xml;
        $xml = $priceGroupAdaptor($xml);

        $priceGroup = $priceGroup->updateOrCreate(['uuid' => $xml['uuid']], $xml);

        return response('Ценовые группы обновлены');
    }
}
