<?php

namespace App\Http\Controllers\Api_1c8;

use App\Http\Controllers\Controller;
use App\Models\PriceType;
use Illuminate\Http\Request;

class PriceTypeController extends BaseController
{
    public function createOrUpdate(Request $request, PriceType $model)
    {
        $xml = $request->xml;

        $priceType = $this->priceTypePrepare([$xml], $model)[0];


        $priceType['parent_uuid'] = $xml['base_type_price'] ?? null;

        if (is_array($priceType['parent_uuid'])) {
            $priceType['parent_uuid'] = null;
        }


        $model->updateOrCreate(['uuid' => $priceType['uuid']], $priceType);


        return response('Типы цен обновлены');
    }


    private function priceTypePrepare(array $priceTypes, PriceType $priceTypeModel): array
    {
        abort_if(count($priceTypes) <= 0, 400, "Нет типов цен");

        $priceTypesUpsert = [];
        foreach ($priceTypes as $priceType) {
            $priceType['parent_uuid'] = $priceType['base_type_price'] ?? null;
            unset($priceType['base_type_price']);
            if (isset($priceType['markup'])) {
                $priceType['markup'] = (float) str_replace(',', '.', $priceType['markup']);
            }

            $priceTypesUpsert[] = $this->withTimestamps($this->arrayFillModelData($priceType, $priceTypeModel));
        }

        return $priceTypesUpsert;
    }
}
