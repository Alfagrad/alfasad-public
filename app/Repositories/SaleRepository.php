<?php

namespace App\Repositories;

use App\Models\Profile;
use App\Models\Sale;
use App\Models\SaleProduct;
use App\Repositories\Interfaces\SaleRepositoryInterface;
use DateTime;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\Collection;

class SaleRepository implements SaleRepositoryInterface
{
    private const BATCH_SIZE = 500;

    public function postCreateOrUpdate($xml): Response
    {
        $sales = $xml['sale'] ?? [];

        if (isset($sales['uuid_document'])) {
            $sales = [$sales];
        }

        Log::info('Начало синхронизации продаж', ['count' => count($sales)]);

        try {
            $batches = array_chunk($sales, self::BATCH_SIZE);

            foreach ($batches as $batchIndex => $salesBatch) {
                DB::transaction(function () use ($salesBatch, $batchIndex) {

                    $now = now();
                    $salesToUpsert = [];

                    foreach ($salesBatch as $saleItem) {
                        $date = $this->isValidDate($saleItem['date'] ?? null)
                            ? $saleItem['date']
                            : null;

                        $salesToUpsert[] = [
                            'uuid_document'     => $saleItem['uuid_document'],
                            'type'              => $saleItem['type'],
                            'type_document'     => $saleItem['type_document'],
                            'number'            => $saleItem['number'],
                            'date'              => $date,
                            'uuid_organization' => $saleItem['uuid_organization'],
                            'uuid_contractor'   => $saleItem['uuid_contractor'],
                            'unp_contractor'    => $saleItem['unp_contractor'],
                            'uuid_partner'      => $saleItem['uuid_partner'],
                            'uuid_contract'     => $saleItem['uuid_contract'],
                            'uuid_agreement'    => $saleItem['uuid_agreement'],
                            'uuid_storage'      => $saleItem['uuid_storage'],
                            'created_at'        => $now,
                            'updated_at'        => $now,
                        ];
                    }

                    DB::table('sales')->upsert(
                        $salesToUpsert,
                        ['uuid_document'],
                        [
                            'type',
                            'type_document',
                            'number',
                            'date',
                            'uuid_organization',
                            'uuid_contractor',
                            'unp_contractor',
                            'uuid_partner',
                            'uuid_contract',
                            'uuid_agreement',
                            'uuid_storage',
                            'updated_at'
                        ]
                    );

                    $uuids = array_column($salesBatch, 'uuid_document');
                    $salesMap = Sale::whereIn('uuid_document', $uuids)
                        ->pluck('id', 'uuid_document')
                        ->toArray();

                    foreach ($salesBatch as $saleItem) {
                        $uuid = $saleItem['uuid_document'];
                        $saleId = $salesMap[$uuid] ?? null;

                        if (!$saleId) continue;

                        if (isset($saleItem['products']['product'])) {
                            $this->processProductsBatch($saleId, $saleItem['products']['product']);
                        }
                    }
                });
            }

            Log::info('Синхронизация продаж завершена успешно', ['count' => count($sales)]);
            return response('Синхронизация продаж выполнена.', 200);
        } catch (\Throwable $th) {
            Log::error('Ошибка синхронизации продаж', ['error' => $th->getMessage()]);
            return response($th->getMessage(), 500);
        }
    }

    /**
     * Обработка и вставка продуктов для одной продажи
     */
    private function processProductsBatch($saleId, $products): void
    {
        $productUuidsFromXml = [];

        if (isset($products['uuid_product'])) {
            $products = [$products];
        }

        $now = now();
        $productsToUpsert = [];

        foreach ($products as $product) {
            if (empty($product['uuid_product'])) continue;

            $productUuidsFromXml[] = $product['uuid_product'];

            $uuidParty = !empty($product['uuid_party']) ? $product['uuid_party'] : null;

            $productsToUpsert[] = [
                'sale_id' => $saleId,
                'uuid_product' => $product['uuid_product'],
                'uuid_party' => $uuidParty,
                'amount' => (float)$product['amount'],
                'price' => (float)$product['price'],
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        DB::table('sale_products')->upsert(
            $productsToUpsert,
            ['sale_id', 'uuid_product'],
            ['uuid_party', 'amount', 'price', 'updated_at']
        );

        DB::table('sale_products')
            ->where('sale_id', $saleId)
            ->whereNotIn('uuid_product', $productUuidsFromXml)
            ->delete();
    }

    /**
     * Проверка даты
     */
    public function isValidDate($date): bool
    {
        if (empty($date)) return false;
        $d = DateTime::createFromFormat('Y-m-d', $date);
        return $d && $d->format('Y-m-d') === $date;
    }

    public function getProfileSaleProducts(Profile $profile): Collection
    {
        return $profile
            ->saleProducts()
            ->getQuery()
            ->join('items', 'items.uuid', '=', 'sale_products.uuid_product')
            ->leftJoin('return_sale_product_selecteds as rsp', function ($join) use ($profile) {
                $join->on('rsp.sale_product_id', '=', 'sale_products.id')
                    ->where('rsp.profile_id', $profile->id)
                    ->where('rsp.partner_unp', $profile->unp);
            })
            ->select([
                DB::raw('MIN(sale_products.id) as sale_product_id'),
                'items.id as item_id',
                'items.uuid as item_uuid',
                'items.name as item_name',
                'items.id_1c',
                DB::raw('SUM(sale_products.amount) as total_amount'),
                DB::raw('MAX(sales.date) as latest_sale_date'),
                DB::raw('MAX(rsp.count) as selected_count'),
            ])
            ->where('sale_products.amount', '>', 0)
            ->groupBy('items.id', 'items.uuid', 'items.name', 'items.id_1c')
            ->orderBy('items.name', 'asc')
            ->get();
    }

    public function getCustomerSaleProductsByManager(string $partnersUuid): Collection
    {
        return SaleProduct::query()
            ->join('sales', 'sales.id', '=', 'sale_products.sale_id')
            ->join('items', 'items.uuid', '=', 'sale_products.uuid_product')
            ->where('sales.uuid_contractor', '=', $partnersUuid)
            ->select([
                DB::raw('MIN(sale_products.id) as sale_product_id'),
                'items.id as item_id',
                'items.uuid as item_uuid',
                'items.name as item_name',
                'items.id_1c',
                DB::raw('SUM(sale_products.amount) as total_amount'),
                DB::raw('MAX(sales.date) as latest_sale_date'),
            ])
            ->where('sale_products.amount', '>', 0)
            ->groupBy('items.id', 'items.uuid', 'items.name', 'items.id_1c')
            ->orderBy('items.name', 'asc')
            ->get();
    }
}
