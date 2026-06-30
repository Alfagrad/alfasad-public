<?php

namespace App\Http\Controllers\Api_1c8;

use Illuminate\Http\Request;
use Illuminate\Http\Response;

use App\Helpers\XMLHelper;
use App\Http\Controllers\Api_1c8\Traits\Delete;
use App\Http\Controllers\Controller;
use App\Models\Adaptors\DiscountItemAdaptor;
use App\Models\Adaptors\V2\DiscountAdaptor;
use App\Models\Adaptors\V2\DiscountAgreementAdaptor;
use App\Models\Adaptors\V2\DiscountValueAdaptor;
use App\Models\Adaptors\V2\DiscountConditionAdaptor;
use App\Models\Discount;
use App\Models\DiscountValue;
use App\Models\DiscountAgreement;
use App\Models\DiscountProduct;
use App\Models\Item;
use App\Models\Agreement;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;


class DiscountController extends Controller
{

    use Delete;

    protected string $model = Discount::class;

    public function __construct(Request $request)
    {
        parent::__construct($request);
    }

    public function createOrUpdate(Request $request, Discount $discountModel)
    {
        $xml = $request->xml;

        [$discounts, $discountValues, $discountConditions] = $this->discountsPrepare([$xml], $discountModel);

        $items = arrayHelper($xml)
            ->get('products.product', [])
            ->wrapIfSingle()
            ->map(fn(array $item): array => (new DiscountItemAdaptor($item))())
            ->all();

        $agreements = arrayHelper($xml)
            ->get('recipients.recipient', [])
            ->wrapIfSingle()
            ->map(fn(array $agreement): array => app(DiscountAgreementAdaptor::class)($agreement))
            ->all();
        // logger(array_column($agreements);

        DB::beginTransaction();
        try {

            $discount = $discountModel->updateOrCreate(['uuid' => $discounts[0]['uuid']], $discounts[0]);

            $discount->values()->delete();
            $discount->values()->createMany($discountValues);

            $discount->items()->sync($items);

            $discount->conditions()->delete();
            $discount->conditions()->createMany($discountConditions[0]);

            if (!empty($agreements)) {
                // 1. Берём все UUID из XML
                $agreementUuids = collect($agreements)
                    ->pluck('agreement_uuid')
                    ->unique()
                    ->values();

                // 2. Оставляем только существующие в БД
                $existingAgreementUuids = Agreement::whereIn('uuid', $agreementUuids)
                    ->pluck('uuid')
                    ->toArray();

                // 3. Фильтруем массив для sync()
                $agreements = collect($agreements)
                    ->whereIn('agreement_uuid', $existingAgreementUuids)
                    ->values()
                    ->toArray();

                // 4. Sync только валидных
                $discount->agreements()->sync($agreements);
            }
        } catch (\Exception $e) {
            logger($e->getMessage());
            abort(500, $e->getMessage());
        }
        DB::commit();

        return response("Дисконт создан (обновлен) успешно.");
    }

    public function agreements(Request $request): Response
    {
        $xml = $request->xml;

        /** Получаем скидку или отваливаемся */
        $discount = Discount::whereUuid($xml['uuid'])->firstOrFail();

        /** Получаем соглашение */
        $agreement = $discount->agreements()->whereUuid($xml['agreement'])->first();

        /** Адаптируем xml в массив для промежуточной таблицы */
        $agreementDiscount = app(DiscountAgreementAdaptor::class)($xml);

        $existingAgreement = Agreement::whereUuid($xml['agreement'])->first();

        if(empty($existingAgreement)) {
            return response('Соглашение не найдено', 200);
        }

        if (!$agreement && $existingAgreement && !$agreementDiscount['date_start']) {
    
            return response('Не указан адата начала акции для соглашения', 200);
        }

        /** Если соглашение не найдено - добавляем */
        if (!$agreement && $existingAgreement) {
            $discount->agreements()->updateExistingPivot(
                $xml['agreement'], 
                $agreementDiscount
            );
    
            return response('Соглашения и даты в акцию добавлены/обновлены', 200);
        }

        return response('Соглашения и даты в акцию добавлены', 200);
    }

    public function products(XMLHelper $XMLHelper, Request $request)
    {

        return new Response("Пока не проверено ", 200);

        // получаем xml данные
        $this->xml_data = $XMLHelper->get_xml($request);

        // авторизация
        if ($response = $this->xml_auth($request)) {
            return $response;
        }

        // поля в XML, которые должны быть заполнены
        $requared_fields = [
            'uuid',
        ];

        // проверка на пустоту
        if ($response = $this->valid_empty($requared_fields)) {
            return $response;
        }

        // берем uuid дисконта
        $discount_uuid = trim($this->xml_data->uuid);

        // проверяем, есть ли дисконт
        $discount = Discount::where('uuid', $discount_uuid)->first(['id']);

        // строка ответа
        $discount_answer = "";

        // если нет
        if (!$discount) {
            // дописываем ответ
            $discount_answer .= " Дисконт в БД отсутствует!";
        }

        // строка ответа
        $product_answer = "";
        // массив не существующих товаров
        $no_item = [];

        // если есть товары
        if ($this->xml_data->products->product && $this->xml_data->products->product->count()) {

            // собираем uuid товаров
            $product_uuids = [];

            foreach ($this->xml_data->products->product as $product) {

                // берем uuid товара
                $product_uuid = $product->uuid;

                // если есть дата начала
                if (trim($product->date)) {

                    // значение даты
                    $date_val = trim($product->date);

                    // имя поля
                    $date_field = "date_start";
                }

                // если есть дата окончания
                if (trim($product->date_end)) {

                    // значение даты
                    $date_val = trim($product->date_end);

                    // имя поля
                    $date_field = "date_end";
                }

                // если есть дата начала или конца
                if (trim($product->date) || trim($product->date_end)) {

                    // берем товар
                    $item = Item::where('uuid', $product->uuid)->first(['uuid']);

                    // если есть
                    if ($item) {

                        // добавляем uuid в массив
                        $product_uuids[] = $item->uuid;
                    } else {

                        $no_item[] = "\n" . $product->uuid;
                    }

                    // пишем в БД
                    DiscountProduct::updateOrCreate([
                        'discount_uuid' => $discount_uuid,
                        'item_uuid' => $product->uuid,
                    ], [
                        $date_field => $date_val,
                    ]);
                }
            }
        } else {

            // дописываем ответ
            $discount_answer .= " Нет товаров в пакете!";
        }

        // если есть отсутствующие в БД товары
        if (count($no_item)) {

            // берем только уникальные
            $no_item = array_unique($no_item);

            // формируем строку
            $no_item_answer = implode("", $no_item);

            // дописываем ответ
            $discount_answer .= " Нет товаров в БД:" . $no_item_answer;
        }

        // если не пусто
        if (count($product_uuids)) {

            foreach ($product_uuids as $item_uuid) {

                // обновляем информацию о дисконте
                $this->getCommonDiscounts($item_uuid);
            }
        }

        $response = new Response("Пакет принят сайтом." . $discount_answer, 200);

        return $response;
    }

    private function discountsPrepare(array $xml, Discount $discountModel): array
    {
        abort_if(count($xml) <= 0, 400, "Ошибка! В пакете дисконты отсутствуют.");

        $discounts = array_map(
            fn(array $discount): array => (new DiscountAdaptor)($discount),
            $xml
        );

        $discountValues = arrayHelper(data_get($xml, '0.discounts.discount', []))->wrapIfSingle()->all();
        $discountValues = collect($discountValues)->map(fn(array $value): array => (new DiscountValueAdaptor($xml[0]['uuid']))($value))->all();

        $discountConditions = collect($xml)->map(fn(array $discount): array => (new DiscountConditionAdaptor)(data_get($discount, 'agreements.agreement', [])))->all();

        return [$discounts, $discountValues, $discountConditions];
    }

    public function syncDiscounts(XMLHelper $XMLHelper, Request $request, Discount $discountModel, DiscountValue $discountValueModel)
    {
        $xml = $XMLHelper->get_xml($request);

        if ($xml->getName() == 'discounts') {

            $discountModel->query()->hide();

            $xml = objectToArray($xml);

            [$discounts, $discountValues] = $this->discountsPrepare($xml['discount'], $discountModel);

            $discountModel->upsert($discounts, ['uuid']);
            $discountModel->values()->upsert($discountValues, ['discount_uuid', 'condition']);

            return response("Скидки синхронизированы");
        }

        return new Response("Ошибка! Пакет не определен.", 400);
    }

    private function getDiscountData(array $data): array
    {
        return $this->withTimestamps(Arr::only($data, app(Discount::class)->getFillable()));
    }

    private function getDiscountValueData(array $discountValue, array $discount): array
    {
        return $this->withTimestamps([
            'discount_uuid' => $discount['uuid'],
            'value' => $discountValue['value'],
            'condition' => $discountValue['condition'] > 0 ? $discountValue['condition'] : 1,
        ]);
    }

    // для ежедневного удаления и обновления через Command
    static public function discountRetype()
    {
        // удаляем просроченые соглашения дисконтов
        DiscountAgreement::where([
            ['date_end', '!=', '0000-00-00'],
            ['date_end', '<', date('Y-m-d', time())]
        ])->delete();

        // удаляем просроченые товары дисконтов
        DiscountProduct::where([
            ['date_end', '!=', '0000-00-00'],
            ['date_end', '<', date('Y-m-d', time())]
        ])->delete();

        // собираем uuid просроченых соглашений
        $agr_uuids = Agreement::where([
            ['date_end', '!=', '0000-00-00'],
            ['date_end', '<', date('Y-m-d', time())]
        ])->pluck('uuid')->toArray();

        // удаляем товары просроченых соглашений
        AgreementProduct::whereIn('agreement_uuid', $agr_uuids)->delete();

        // удаляем просроченые соглашения
        Agreement::where([
            ['date_end', '!=', '0000-00-00'],
            ['date_end', '<', date('Y-m-d', time())]
        ])->delete();

        // переписываем строки общих дисконтов
        self::allCommonDiscountStrings();
    }
}
