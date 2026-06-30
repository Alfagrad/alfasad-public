<?php

namespace App\Http\Controllers\Catalogue\Queries;

use App\Http\Controllers\Catalogue\Queries\Interfaces\Queryable;
use App\Models\Item;
use App\Models\NomenclatureType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class SpareParts extends BasePromo implements Queryable
{

    public bool $singular = true;

    public static function getSparePartsSegmentNomenclatureTypes($isSpareSchemesPage = false): array
    {
        $uuids = Item::select('nomenclature_type_uuid')
            ->spare()
            ->when(
                $isSpareSchemesPage,
                fn(Builder $q): Builder => $q
                    ->where('main_product_type', '!=', null)
                    ->inAmount()
            )
            ->distinct()
            ->pluck('nomenclature_type_uuid')
            ->all();

        return NomenclatureType::select('name', 'uuid')
            ->whereIn('uuid', $uuids)
            ->distinct()
            ->pluck('name', 'uuid')
            ->all();
    }

    public function getSparePartsProductTypes(): array
    {
        $items = Item::query()
            ->spare()
            ->available()
            ->inAmount()
            ->whereNotNull('main_product_type')
            ->select('nomenclature_type_uuid', 'main_product_type', 'main_product_model')
            ->get()
            ->groupBy('nomenclature_type_uuid');

        return $items
            ->map(function ($items, $uuid) {
                return [
                    'nomenclature_type_uuid' => $uuid,
                    'products' => $items
                        ->groupBy('main_product_type')
                        ->map(function ($group, $mainProductType) {
                            return [
                                'main_product_type' => $mainProductType,
                                'main_product_models' => $group
                                    ->pluck('main_product_model')
                                    ->unique()
                                    ->filter()
                                    ->values()
                                    ->toArray(),
                            ];
                        })
                        ->values()
                        ->toArray()
                ];
            })
            ->values()
            ->toArray();
    }

    public function itemsQuery(): Builder|Relation
    {
        $query = Item::query()
            ->select('items.name', 'items.id_1c', 'items.uuid')
            ->withPriceOpt()

            ->join('categories', 'items.category_uuid', '=', 'categories.uuid')

            // is_component
            ->join('attribute_item as ai_component', function ($join) {
                $join->on('ai_component.item_uuid', '=', 'items.uuid')
                    ->where('ai_component.attribute_id', 5)
                    ->where('ai_component.value', 1);
            })

            // quality (для order by)
            ->join('attribute_item as ai_quality', function ($join) {
                $join->on('ai_quality.item_uuid', '=', 'items.uuid')
                    ->where('ai_quality.attribute_id', 13);
            })

            // is_hide
            ->leftJoin('attribute_item as ai_hide', function ($join) {
                $join->on('ai_hide.item_uuid', '=', 'items.uuid')
                    ->where('ai_hide.attribute_id', 1);
            })
            ->whereNull('ai_hide.item_uuid')

            // amount
            ->join('amount_item as ai_amount', function ($join) {
                $join->on('ai_amount.item_uuid', '=', 'items.uuid')
                    ->where('ai_amount.amount_id', 1)
                    ->where('ai_amount.value', '>', 0);
            })

            ->addSelect([
                'ai_amount.value as amount',
                'ai_quality.value as quality',
            ])

            ->addSelect(DB::table('item_images')->jsonSubselect(
                table: 'item_images',
                foreignColumn: 'item_uuid',
                localColumn: 'items.uuid',
                fields: ['image', 'image_mid', 'image_sm'],
                alias: 'images_json'
            ))

            ->whereNotNull('items.id_1c')
            ->distinct();

        return $query;
    }

    public function __invoke(Builder|Collection|Relation|null $builder = null): Collection|LengthAwarePaginator
    {
        $builder ??= $this->itemsQuery();
        $items = $builder->paginate(config('pagination.per_page'));

        $category = $this->category('Запчасти', $items);

        return collect([$category]);
    }
}