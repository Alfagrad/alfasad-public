<?php

namespace App\Http\Controllers\Api_1c8;

use Illuminate\Http\Request;
use Illuminate\Http\Response;

use App\Http\Requests;
use App\Helpers\XMLHelper;
use App\Models\Adaptors\V2\AgreementAdaptor;
use App\Models\Adaptors\V2\AgreementItemAdaptor;
use App\Models\Adaptors\V2\AgreementPriceGroupAdaptor;
use App\Models\Agreement;
use App\Models\AgreementProduct;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AgreementController extends BaseController
{
    public function __construct(Request $request)
    {
        parent::__construct($request);
    }

    public function postCreateOrUpdate(XMLHelper $XMLHelper, Request $request, Agreement $agreementModel)
    {
        $xml = $XMLHelper->get_xml($request, true);

        // $xml = $this->arrayFillModelData($xml, $agreementModel);


        //        $requared_fields = ['uuid','name','formula'];
        //
        //        if ($response = $this->valid_empty($requared_fields)) {
        //            return $response;
        //        }


        //        $uuid = trim($xml->uuid);
        //
        //        // записываем данные из xml в data
        //        $data = array(
        //            'uuid' => $uuid,
        //            'name' => trim($xml->name),
        //            'partner' => trim($xml->partner),
        //            'unp' => trim($xml->unp),
        //            'date' => trim($xml->date),
        //            'date_end' => trim($xml->date_end),
        //        );

        $adaptor = new AgreementAdaptor();
        $xml = $adaptor($xml);

        $priceGroups = arrayHelper($xml)
            ->dataGet('price_groups.price_group', [])
            ->wrapIfSingle()
            ->keyBy('uuid')
            ->map(fn(array $priceGroup): array => (new AgreementPriceGroupAdaptor)($priceGroup))
            ->all();

        $items = arrayHelper($xml)
            ->dataGet('products.product', [])
            ->wrapIfSingle()
            ->keyBy('uuid')
            ->map(fn(array $priceGroup): array => (new AgreementItemAdaptor)($priceGroup))
            ->all();

        try {
            DB::beginTransaction();
            $agreement = $agreementModel->updateOrCreate(Arr::only($xml, ['uuid']), $xml);
            $agreement->items()->sync($items);
            $agreement->price_groups()->sync($priceGroups);
            DB::commit();
        } catch (\Exception $e) {
            logger(sprintf('%d - %s', $e->getCode(), $e->getMessage()));
        }


        //        $products = data_get($xml, 'products.product', []);
        //        $products = array_wrap_if_single($products);


        //        $agreement->items()->detach();
        //        $agreementItems = [];
        //        foreach ($products as $product){
        //            $agreementItems[$product['uuid']] = [
        //                'price_rub' => $product['price'],
        //                'formula' => intval(str_replace("ДилерBYN", "", $product['formula']))
        //            ];
        //        }
        //
        //        $agreement->items()->attach($agreementItems);


        //        if (isset($xml->products->product) && $xml->products->product->count()) {
        //
        //            // берем товары по текущему соглашению
        //            $prods = AgreementProduct::where('agreement_uuid', $uuid);
        //
        //            // если есть
        //            if ($prods->get()->count()) {
        //                // удаляем
        //                $prods->delete();
        //            }
        //
        //            foreach ($xml->products->product as $product) {
        //
        //                // берем uuid товара
        //                $prod_uuid = trim($product->uuid);
        //
        //                // берем значение цены
        //                $price = doubleval(trim($product->price));
        //
        //                // берем формулу
        //                $formula = trim($product->formula);
        //
        //                // если нет uuid или price, пропускаем итерацию
        //                if (!$prod_uuid || !($price || $formula)) {
        //                    continue;
        //                }
        //
        //                // собираем данные
        //                $data_prod = array(
        //                    'agreement_uuid' => $uuid,
        //                    'item_uuid' => $prod_uuid,
        //                    'price_rub' => $price,
        //                );
        //
        //                // обрабатываем формулу
        //                $formula = intval(str_replace("ДилерBYN", "", $formula));
        //                $data_prod['formula'] = $formula;
        //
        //                // записываем в БД
        //                AgreementProduct::insert($data_prod);
        //            }
        //        }

        $response = response("Соглашение добавлено(обновлено) успешно!");

        return $response;
    }

    public function deleteAgreement(XMLHelper $XMLHelper, Request $request, Agreement $agreementModel)
    {
        $this->delete($XMLHelper, $request, $agreementModel);

        return response("Соглашение удалено!");

        // берем uuid
        $uuid = trim($xml->uuid);

        // берем соглашение
        $agreement = Agreement::where('uuid', $uuid)->first();

        // если нет
        if (!$agreement) {

            $response = new Response("Соглашения {$uuid} НЕ существует!", 200);
        } else {

            // берем товары по соглашению
            $prods = AgreementProduct::where('agreement_uuid', $uuid);

            // если есть
            if ($prods->get()->count()) {
                // удаляем
                $prods->delete();
            }

            // удаляем соглашение
            $agreement->delete();

            $response = new Response("Соглашение {$uuid} удалено!", 200);
        }

        return $response;
    }
}
