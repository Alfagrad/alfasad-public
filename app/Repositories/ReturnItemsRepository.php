<?php

namespace App\Repositories;

use App\Events\ReturnItemsProcessed;
use App\Models\ReturnSale;
use App\Models\ReturnSalesProduct;
use App\Models\ReturnSaleProductSelected;
use App\Repositories\Interfaces\ReturnItemsRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ReturnItemsRepository implements ReturnItemsRepositoryInterface
{
    public function returnedItemsQuery(): LengthAwarePaginator
    {
        return profile()
            ->returnSales()
            ->with('returnSalesProducts')
            ->paginate(10);
    }

    public function getReturnClientItemsToConfirm(string $unp): array
    {
        return ReturnSaleProductSelected::with([
            'saleProduct' => function($query) {
                $query->withTotalAmount()->with(['item', 'sale']);
            }
        ])
        ->where('partner_unp', $unp)
        ->get()
        ->map(function($item) {
            return [
                'id' => $item->id,
                'sale_product_id' => $item->sale_product_id,
                'id_1c' => $item->saleProduct->item->id_1c ?? null,
                'item_name' => $item->saleProduct->item->name ?? 'Без названия',
                'count' => $item->count,
                'latest_sale_date' => $item->saleProduct->created_at?->format('d.m.Y') ?? '',
                'total_amount' => $item->saleProduct->total_amount ?? 0,
            ];
        })->toArray();
    }

    public function getManagerReturnItemsToConfirm(string $staff_uuid): LengthAwarePaginator
    {
        return ReturnSale::with([
                'returnSalesProducts.saleProduct.sale.partner.staff',
                'returnSalesProducts.saleProduct.item',
                'returnSalesProducts.returnSale'
            ])
            ->whereHas(
                'returnSalesProducts.saleProduct.sale.partner.staff',
                function($query) use ($staff_uuid) {
                    $query->where('uuid', $staff_uuid);
            })
            ->paginate(10);
    }

    public function createReturnSale($uuidPartner, array $productsData, $unp, $comment = null, $status)
    {
        return DB::transaction(function () use ($uuidPartner, $productsData, $unp, $comment, $status) {
            $returnSale = ReturnSale::create([
                'uuid_partner' => $uuidPartner,
                'unp' => $unp,
                'comment' => $comment,
                'status' => $status
            ]);

            $returnSaleProducts = [];

            foreach ($productsData as $product) {
                $returnSaleProducts[] = [
                    'return_sale_id' => $returnSale->id,
                    'sale_product_id' => $product['sale_product_id'],
                    'type' => $product['type'],
                    'return_sale_product_amount' => $product['return_sale_product_amount'],
                    'status' => $product['status'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            ReturnSalesProduct::insert($returnSaleProducts);

            if (app('isManager')) {
                $profile = profile();
                $returnRequests = [];

                foreach ($productsData as $item) {
                    if($item['status'] === 'Обрабатывается') {
                        $returnRequests[] = $item;
                    }
                }

                $result = [];   
                $id = $returnSale->id;

                foreach ($returnRequests as $item) {
                    $item['comment'] = $comment;
                    $result[$id][] = $item;

                }

                try {
                    if(count($result) > 0) {
                        event(new ReturnItemsProcessed($result, $profile));
                    }
                } catch (\Throwable $th) {
                    Log::error('Не удалось обработать заявки на возврат', [
                        'profile' => $profile->id,
                        'error' => $th->getMessage()
                    ]);
                }
            }

            return $returnSale;
        });
    }
}
