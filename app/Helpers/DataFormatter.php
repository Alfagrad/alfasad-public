<?php

namespace App\Helpers;

use Carbon\Carbon;
use Illuminate\Support\Collection;

class DataFormatter
{
    public static function formatOrdersData($orders): Collection
    {
        return collect($orders->toArray()['data'])->map(function ($order) {
            // Форматируем items
            $order['items'] = collect($order['items'])->map(function ($item) {
                // Округление цен
                $item['pivot']['item_price'] = round($item['pivot']['item_price'], 2);
                $item['pivot']['item_sum_price'] = round($item['pivot']['item_sum_price'] ?? 0, 2);

                // Форматирование дат
                $item['pivot']['created_at'] = Carbon::parse($item['pivot']['created_at'])->format('d.m.Y H:i');
                $item['pivot']['updated_at'] = Carbon::parse($item['pivot']['updated_at'])->format('d.m.Y H:i');

                return $item;
            })->toArray();

            // Округление общей суммы
            $order['total_price'] = round($order['total_price'], 2);

            return $order;
        });
    }

    public static function formatedReturnsData($returns): Collection
    {
        return collect($returns->toArray()['data'])->map(function ($return) {
            $return['created_at'] = Carbon::parse($return['created_at'])->format('d.m.Y H:i');
            $return['return_products'] = collect($return['return_sales_products'])->map(function ($item) {
                return [
                    'iteme_code' => $item['sale_product']['item']['id_1c'] ?? null,
                    'item_name' => $item['sale_product']['item']['name'] ?? null,
                    'status' => $item['status'] ?? null,
                    'item_price' => $item['sale_product']['price'] ?? null,
                    'item_return_amount' => $item['return_sale_product_amount'],
                ];
            });

            unset($return['return_sales_products']);

            return $return;
        });
    }

    public function formatedProfileRealizationData($realization): array
    {
        if (!$realization) {
            return ['profile_segment' => 'Данный профиль не существует'];
        }

        $profileSegment = match (true) {
            $realization->realization_sum < 10000 => [
                'profile_segment' => 'C',
                'next_segment_order_sum' => round(10000 - $realization->realization_sum, 2)
            ],
            $realization->realization_sum < 40000 => [
                'profile_segment' => 'B',
                'next_segment_order_sum' => round(40000 - $realization->realization_sum, 2)
            ],
            default => [
                'profile_segment' => 'A',
            ]
        };

        return $profileSegment;
    }

    public function formatedProfileRepairsData($repairs): array
    {
        return $repairs->map(function ($repair) {
            return [
                'id' => $repair['id'],
                'id_1c' => $repair['id_1c'],
                'document_name' => $repair['document_name'],
                'receipt_date' => $repair['receipt_date'],
                'item_name' => $repair['name'],
                'state_name' => $repair['state_name'],
            ];
        })->toArray();
    }
}