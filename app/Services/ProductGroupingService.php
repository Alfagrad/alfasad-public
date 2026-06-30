<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use App\Models\Item;

class ProductGroupingService
{
    public function groupByProductType(array $productData): array
    {
        $products = [];

        foreach ($productData as $sparePartsProductType) {
            $products[] = $sparePartsProductType['products'];
        }

        $result = [];

        foreach ($products as $level1) {
            foreach ($level1 as $item) {
                $type = $item['main_product_type'];

                if (!isset($result[$type])) {
                    $result[$type] = [
                        'main_product_type' => $type,
                        'main_product_models' => []
                    ];
                }

                $result[$type]['main_product_models'] = array_merge(
                    $result[$type]['main_product_models'],
                    $item['main_product_models']
                );
            }
        }

        $result = $this->removeDuplicates($result);

        $itemsWithSchemes = Cache::remember(
            'items-with-schemes',
            now()->addDay(),
            fn() => Item::class::has('schemes')
                ->select('name')
                ->notCheap()
                ->inAmount()
                ->get()
                ->pluck('name')
                ->toArray()
        );

        foreach ($result as &$product) {
            $product['main_product_models'] = array_values(
                array_filter(
                    $product['main_product_models'],
                    function ($model) use ($itemsWithSchemes) {
                        foreach ($itemsWithSchemes as $name) {
                            if (str_contains($name, $model)) {
                                return true;
                            }
                        }

                        return false;
                    }
                )
            );
        }

        return $result;
    }

    private function removeDuplicates(array $grouped): array
    {
        foreach ($grouped as &$item) {
            $item['main_product_models'] = array_values(array_unique($item['main_product_models']));
        }

        return array_values($grouped);
    }
}