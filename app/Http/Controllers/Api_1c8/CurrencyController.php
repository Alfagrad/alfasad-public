<?php

namespace App\Http\Controllers\Api_1c8;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class CurrencyController extends BaseController
{

    public function __invoke(Request $request, Setting $settingModel)
    {

        //        $requared_fields = ['id_1c','rate',];
        //
        //        if ($response = $this->valid_empty($requared_fields)) {
        //            return $response;
        //        }

        //        $id_1c = trim($this->xml_data->id_1c);// берем код
        //        $rate = trim($this->xml_data->rate);// берем курс



        //        if ($xml['id_1c'] == "001") {// id_1c - 001 - курс для опта
        //            $settingModel->findOrFail(15)->update(['value' => $xml['rate']]);
        //
        ////            $prod_uuids = Item::where('discount_str', '!=', null)->pluck('uuid')->toArray();
        ////
        ////            if (count($prod_uuids)) {
        ////                foreach ($prod_uuids as $item_uuid) {
        ////                    $this->getCommonDiscounts($item_uuid);
        ////                }
        ////            }
        //
        //            $response = new Response("Курс для валюты {$id_1c} обновлен", 200);
        //
        //        } elseif ($id_1c == "002") {  // id_1c - 002 - курс для МРЦ
        //            Setting::where('id', 16)->update([
        //                'value' => $rate,
        //            ]);
        //            $response = new Response("Курс для валюты {$id_1c} обновлен", 200);
        //        } else {
        //            $response = new Response("Некорректное значение поля id_1c!", 200);
        //        }

        try {
            $settingModel->findOrFail(15)->update(['value' => $request->xml['rate']]);
        } catch (\Exception $e) {
            logger($e->getMessage());
            return new Response($e->getMessage(), 500);
        }
        return new Response("Курс для валюты обновлен", 200);
    }
}
