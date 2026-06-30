<?php

namespace App\Http\Controllers\Api_1c8;

use App\Actions\Resize\ResizeImages;
use App\Jobs\CheapJob;
use App\Jobs\FileGuide;
use App\Jobs\FileResize;
use App\Models\Adaptors\AmountAdaptor;
use App\Models\Adaptors\ReserveAdaptor;
use App\Models\Adaptors\FileAdaptor;
use App\Models\Adaptors\V2\ItemAdaptor;
use App\Models\Adaptors\PriceAdaptor;
use App\Models\Adaptors\V2\CheapAdaptor;
use App\Models\Adaptors\V3\ItemAdaptor as V3ItemAdaptor;
use App\Models\Attribute;
use Illuminate\Http\Request;
use App\Models\Item;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ItemController extends BaseController
{

    public function __construct(Request $request)
    {
        parent::__construct($request);
    }

    public function postCreateOrUpdate(Request $request, Item $itemModel)
    {
        $this->prepareAndUpdateItems([$request->xml], $itemModel);
        return response('Товар обновлен');
    }

    public function postDelete(Request $request, Attribute $attributeModel, Item $itemModel)
    {
        $attribute = $attributeModel->getIsHide();
        $itemModel->whereUuid($request->xml['uuid'])->first()?->addAttribute($attribute);
        return response("Товар помечен на удаление!");
    }

    public function postAddCount(Request $request, Item $itemModel)
    {
        try {           
            $items = collect(array_wrap_if_single($request->xml))
                ->keyBy('uuid')
                ->all();
    
            // Типы остатков
            $amountTypes = $itemModel->amounts()
                ->getRelated()
                ->pluck(['id', 'ut_slug'])
                ->all();
    
            // Существующие товары
            $dbItems = $itemModel
                ->select('uuid')
                ->whereIn('uuid', array_keys($items))
                ->get();
    
            // Преобразуем в нужный вид
            $upsertItems = $dbItems
                ->map(fn(Item $dbItem): array => (new AmountAdaptor($items[$dbItem->uuid], $amountTypes))())
                ->collapse()
                ->all();

            $upsertItems = collect($upsertItems)
                ->sortBy(['item_uuid', 'amount_id'])
                ->values()
                ->all();

            // Обновляем
            $chunks = array_chunk($upsertItems, 50);

            foreach ($chunks as $chunk) {
                retry(3, function () use ($itemModel, $chunk) {
                    $itemModel->amounts()
                        ->newPivotStatement()
                        ->upsert($chunk, ['item_uuid', 'amount_id']);
                }, 300);
            }

            $this->updateReserves($items);
    
            return response("Количество успешно обновлено");

        } catch (\Exception $e) {
            Log::error('Ошибка в postAddCount', ['error' => $e->getMessage()]);

            return response('Ошибка. Количество не обновлено', 500);
        }
    }

    public function updateReserves($items) {
        $reserveData = (new ReserveAdaptor($items))();
        $now = now();

        $reserveData = collect($reserveData)
            ->map(function ($item) use ($now) {
                // Добавляем временные метки для всех записей
                $item['created_at'] = $now;
                $item['updated_at'] = $now;
                return $item;
            })
            ->toArray();

        $uuidsToRemove = array_keys($items);
        $uuidsToRemove = collect($uuidsToRemove)
            ->chunk(50)
            ->toArray();

        $chunksReserveUpdate = collect($reserveData)
            ->groupBy('item_uuid')
            ->toArray();

        foreach ($uuidsToRemove as $chunk) {
            retry(3, function () use ($chunk) {
                DB::table('reserves')
                    ->whereIn('item_uuid', $chunk)
                    ->delete();
            }, 300);
        }

        foreach ($chunksReserveUpdate as $chunk) {
            retry(3, function () use ($chunk) {
                DB::table('reserves')
                    ->upsert($chunk, ['item_uuid', 'partner_uuid']);
            }, 300);
        }
    }

    public function syncCount()
    {
        DB::table('amount_item')->truncate();

        return response("Количество успешно очищено");
    }

    public function postAddPrice(Request $request, Item $itemModel)
    {
        try {
            $items = collect(array_wrap_if_single($request->xml['products']['product'] ?? []))
                ->groupBy('uuid')
                ->all();

            $items2 = collect(array_wrap_if_single($request->xml['products2']['product'] ?? []))
                ->groupBy('uuid')
                ->all();

            $uuids = (count($items) > 0) ? array_keys($items) : array_keys($items2);
    
            // Типы цен
            $priceTypes = $itemModel
                ->prices()
                ->getRelated()
                ->pluck(['id', 'ut_slug'])
                ->all();
    
            // Существующие товары
            $dbItems = $itemModel->select('uuid')->whereIn('uuid', $uuids)->get();
    
            $upsertItemsByPriceId = $dbItems->map(
                fn(Item $dbItem): array => ($items[$dbItem->uuid] ?? collect())->map(
                    fn(array $item): array => (new PriceAdaptor($item, true, $priceTypes))()
                )->all()
            )->flatten(1)->all();
    
            $upsertItemsByUuidTypePrice = $dbItems->map(
                fn(Item $dbItem): array => ($items2[$dbItem->uuid] ?? collect())->map(
                    fn(array $item): array => V3ItemAdaptor::priceTypes($item)
                )->all()
            )->flatten(1)->all();
    
            if (!empty($upsertItemsByPriceId) && count($upsertItemsByPriceId) > 0) {
                $itemModel->prices()->newPivotStatement()->upsert($upsertItemsByPriceId, ['item_uuid', 'price_id']);
            }
    
            if (!empty($upsertItemsByUuidTypePrice) && count($upsertItemsByUuidTypePrice) > 0) {
                DB::table('item_price_type')->upsert($upsertItemsByUuidTypePrice, ['item_uuid', 'price_type_uuid']);
            }
    
            return response("Цены успешно обновлены");

        } catch (\Exception $e) {
            Log::error('Ошибка в postAddPrice', ['error' => $e->getMessage()]);
        }
    }

    public function syncPrice(Item $itemModel)
    {
        // $itemModel->pricesType()->detach();

        return response("Цены успешно очищены");
    }


    public function syncItems(Request $request, Item $itemModel)
    {
        $this->prepareAndUpdateItems($request->xml, $itemModel);
        return response('Товары успешно синхронизированы');
    }

    private function prepareAndUpdateItems(array $xmlItems, Item $itemModel): void
    {
        $dbAttributesTypes = $itemModel->attributes()
            ->getRelated()
            ->pluck(['id', 'ut_slug'])
            ->all();

        $dbCharacteristicsUuids = $itemModel->characteristics()
            ->getRelated()
            ->pluck('uuid')
            ->all();

        $dbSchemesUuids = $itemModel->schemes()
            ->getRelated()
            ->pluck('uuid')
            ->all();

        $xmlItems = array_wrap_if_single($xmlItems);
        $xmlItems = collect($xmlItems)
            ->map(fn(array $item): array => (new ItemAdaptor())($item))
            ->filter()
            ->all();

        foreach ($xmlItems as $xmlItem) {

            try {
                // logger($xmlItem);
                $item = $itemModel->updateOrCreate(['uuid' => $xmlItem['uuid']], $xmlItem);

                // Объединяем с главной, т.к. со стороны УТ сложно выделить главную. Поэтому она передается мне отдельно
                $images = arrayHelper($xmlItem['images']['image'] ?? [])
                    ->wrapIfSingle()
                    ->dataGet('*.path', [])
                    ->unshift($xmlItem['image'] ?? null)
                    ->filter()
                    ->mapWithKeys(fn(string $image): array => [$image => (new FileAdaptor($image))()])
                    ->all();

                if(!empty($images)) {
                    Log::info('Обработка изображений');
                    FileResize::dispatch($item, $images, ResizeImages::class);
                }

                $guides = arrayHelper($xmlItem['manuals']['manual'] ?? [])
                    ->wrapIfSingle()
                    ->dataGet('*.path', [])
                    ->filter()
                    ->mapWithKeys(fn(string $guide): array => [$guide => (new FileAdaptor($guide))()])
                    ->all();
                FileGuide::dispatch($item, $guides);

                $cheaps = $xmlItem['quality_product_uuid'] ?? (new CheapAdaptor)($xmlItem);

                CheapJob::dispatch($item, $cheaps);

                // $attributes = collect($xmlItem)
                //     ->only(array_keys($dbAttributesTypes))
                //     ->mapWithKeys(fn(string $value, string $name): array => [$dbAttributesTypes[$name] => compact('value')])
                //     ->toArray();
                // $item->attributes()->sync($attributes);

                $attributePivot = [];

                foreach ($dbAttributesTypes as $utSlug => $attributeId) {

                    if (!isset($xmlItem[$utSlug])) {
                        continue;
                    }

                    $attributePivot[] = [
                        'item_uuid'    => $xmlItem['uuid'],
                        'attribute_id' => $attributeId,
                        'value'        => $xmlItem[$utSlug],
                    ];
                }

                if (!empty($attributePivot)) {

                    DB::table('attribute_item')->where('item_uuid', $xmlItem['uuid'])
                        ->delete();

                    DB::table('attribute_item')->upsert(
                        $attributePivot,
                        ['item_uuid', 'attribute_id'],
                        ['value']
                    );
                }

                $schemes = explode(',', $xmlItem['schemes'] ?? '');
                $schemes = array_map('trim', array_filter($schemes));
                $schemes = array_intersect($schemes, $dbSchemesUuids);
                $item->schemes()->sync($schemes);

                $characteristics = collect($xmlItem['characteristics']['characteristic'] ?? [])->all();
                $characteristics = array_wrap_if_single($characteristics);
                $characteristics = collect($characteristics)
                    ->keyBy('uuid')
                    ->map(fn(array $characteristic): array => arr()->only($characteristic, ['value']))
                    ->filter()
                    ->all();
                $characteristics = array_intersect_key($characteristics, array_flip($dbCharacteristicsUuids));

                $item->characteristics()->sync($characteristics);
            } catch (\Exception $th) {
                logger(sprintf('%d - %s', $th->getCode(), $th->getMessage()));
            }
        }
    }
}
