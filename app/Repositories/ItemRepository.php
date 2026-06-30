<?php

namespace App\Repositories;

use App\Models\Item;
use App\Support\Builders\ItemClientBuilder;
use App\Support\Builders\ItemServiceBuilder;
use App\Support\ValueObjects\ProfileRoleValueObject;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ItemRepository
{
    public function getItem(BelongsToMany|Builder|Item $item): BelongsToMany|Builder
    {
        $selects = [
            'items.id_1c',
            'items.uuid',
            'items.name',
            'items.category_uuid',
            'items.price_group_uuid',
            'items.analogue_container_uuid',
            'amount.value as amount',
            'expected.value as expected',
            'expected_date.value as expected_date',
            'quality.value as quality',
            'items.weight',
            'items.more_about',
            'items.content',
            'items.brand_uuid',
            'items.factory',
            'items.apply',
            'items.country',
            'items.life_time',
            'items.barcode',
            'items.cert_name',
            'items.depth',
            'items.width',
            'items.height',
            'items.guarantee_period',
            'items.vendor_code',
            'items.forget_buy',
            'items.buy_with',
            'items.equipment',
            'items.video',
        ];

        $item->available()
            ->select(
                ...$selects
            );

        $item->withCataloguePrices();

        /** @var ProfileRoleValueObject $role */
        $role = profile()->role;
        $item = match (true) {
            $role->isService() => ItemServiceBuilder::build($item),
            default => ItemClientBuilder::build($item),
        };

        return $item;
    }

    public function catalogue(BelongsToMany|Builder $query): BelongsToMany|Builder
    {
        $selects = [
            'items.id_1c',
            'items.uuid',
            'items.name',
            'items.video',
            'items.category_uuid',
            'items.price_group_uuid',
            'items.analogue_container_uuid',
            'categories.name as category_name',
            'categories.default_sort as category_default_sort',
            'amount.value as amount',
            'expected.value as expected',
            'expected_date.value as expected_date',
            'quality.value as quality',
        ];
        $query->available()
            ->select(
                ...$selects
            )
            ->withCount('schemes')
            ->withDiscounts()
            ->with([
                'cheaps' => function (BelongsToMany $q) {
                    $q->with([
                        'disc' => fn(BelongsToMany $q) => $q
                            ->select('discounts.*')
                            ->addSelect(DB::table('discount_conditions')->jsonSubselect(
                                table: 'discount_conditions',
                                foreignColumn: 'discount_uuid',
                                localColumn: 'discounts.uuid',
                                fields: ['segment_partner_uuid', 'one_time_sales_volume'],
                                alias: 'conditions_json'
                            ))
                            ->addSelect(DB::table('discount_values')->jsonSubselect(
                                table: 'discount_values',
                                foreignColumn: 'discount_uuid',
                                localColumn: 'discounts.uuid',
                                fields: ['price_group_uuid', 'value'],
                                alias: 'values_json'
                            ))
                    ])
                        ->select('items.uuid', 'items.name', 'items.id_1c')
                        ->addSelect(DB::table('item_price')->jsonSubselect(
                            table: 'item_price',
                            foreignColumn: 'item_uuid',
                            localColumn: 'items.uuid',
                            fields: ['item_price.value as value', 'prices.slug as slug'],
                            join: 'JOIN prices ON prices.id = item_price.price_id',
                            alias: 'prices_json',
                        ));
                }
            ]);

        $query->join('categories', 'items.category_uuid', '=', 'categories.uuid');

        $query->withCataloguePrices();

        /** Остатки */
        $query->addSelect(DB::table('amount_item')->jsonSubselect(
            table: 'amount_item',
            foreignColumn: 'item_uuid',
            localColumn: 'items.uuid',
            fields: ['amount_item.value as value', 'amounts.slug as slug'],
            join: 'JOIN amounts ON amounts.id = amount_item.amount_id',
            alias: 'amounts_json',
            where: 'AND amounts.slug IN("amount", "expected", "expected_date")'
        ));

        /** Аналоги */
        $query->addSelect(DB::table('items')->jsonSubselect(
            table: 'items',
            foreignColumn: 'analogue_container_uuid',
            localColumn: 'items.analogue_container_uuid',
            fields: ['name', 'id_1c'],
            alias: 'analogues_json'
        ));

        /** Аттрибуты */
        $query->addSelect(DB::table('attribute_item')->jsonSubselect(
            table: 'attribute_item',
            foreignColumn: 'item_uuid',
            localColumn: 'items.uuid',
            fields: ['attribute_item.value as value', 'attributes.slug as slug'],
            join: 'JOIN attributes ON attributes.id = attribute_item.attribute_id',
            alias: 'attributes_json'
        ));

        /** Характеристики */
        $query->addSelect(DB::table('characteristic_item')->jsonSubselect(
            table: 'characteristic_item',
            foreignColumn: 'item_uuid',
            localColumn: 'items.uuid',
            fields: ['characteristic_item.value as value', 'characteristics.name as name', 'characteristics.uuid as uuid'],
            join: 'JOIN characteristics ON characteristics.uuid = characteristic_item.characteristic_uuid',
            alias: 'characteristics_json',
            where: 'AND characteristics.is_hide != 1'
        ));

        /** Гайды */
        $query->addSelect(DB::table('item_guides')->jsonSubselect(
            table: 'item_guides',
            foreignColumn: 'item_uuid',
            localColumn: 'items.uuid',
            fields: ['file'],
            alias: 'guides_json'
        ));

        /** Картинки */
        $query->addSelect(DB::table('item_images')->jsonSubselect(
            table: 'item_images',
            foreignColumn: 'item_uuid',
            localColumn: 'items.uuid',
            fields: ['image', 'image_mid', 'image_sm'],
            alias: 'images_json'
        ));

        /** Сегменты */
        $query->addSelect(DB::table('item_segment_nomenclature')->jsonSubselect(
            table: 'item_segment_nomenclature',
            foreignColumn: 'item_uuid',
            localColumn: 'items.uuid',
            fields: ['segment_nomenclatures.uuid as uuid', 'segment_nomenclatures.name as name'],
            join: 'JOIN segment_nomenclatures ON segment_nomenclatures.uuid = item_segment_nomenclature.segment_nomenclature_uuid',
            alias: 'segments_json'
        ));

        /** @var ProfileRoleValueObject $role */
        $role = profile()->role;
        $query = match (true) {
            $role->isService() => ItemServiceBuilder::build($query),
            default => ItemClientBuilder::build($query),
        };

        return $query;
    }

    public function cart(BelongsToMany|Builder $query): BelongsToMany|Builder
    {
        return $this->catalogue($query)->addSelect('items.weight');
    }

    public function item(BelongsToMany|Builder $query): BelongsToMany|Builder
    {
        return $this->catalogue($query)->addSelect(
            'items.weight',
            'items.more_about',
            'items.content',
            'items.brand_uuid',
            'items.factory',
            'items.apply',
            'items.country',
            'items.life_time',
            'items.barcode',
            'items.cert_name',
            'items.depth',
            'items.width',
            'items.height',
            'items.guarantee_period',
            'items.vendor_code',
            'items.forget_buy',
            'items.buy_with',
            'items.equipment',
        );
    }

    public static function price(Builder $query, bool|null $includeLogisticsStage = false): Builder
    {
        $query ??= Item::query();

        $selects = [
            'items.id_1c',
            'items.uuid',
            'items.name',
            'items.category_uuid',
            'items.price_group_uuid',
            'items.more_about',
            'items.equipment',
            'items.apply',
            'items.content',
            'items.factory',
            'items.life_time',
            'items.country',
            'items.barcode',
            'items.cert_name',
            'items.depth',
            'items.width',
            'items.height',
            'items.weight',
            'items.vendor_code',
            'items.guarantee_period',
            'items.codeTNVD',
            'items.category_id_1c',
        ];

        $query
            ->distinct('items.uuid')
            ->availableForPrice($includeLogisticsStage)
            ->select('c1.name as category_name', ...$selects)
            ->groupBy('category_name', ...$selects)
            ->withPricePrices()
            ->withAttributes('is_new_item', 'is_importer', 'is_adjustable')
            ->withDiscounts()
            ->withBrand('name')
            ->withAmounts('amount', 'expected', 'expected_date', 'logistics_stage')
            ->leftJoin('categories as c1', 'items.category_uuid', '=', 'c1.uuid')
            ->leftJoin('categories as c2', 'c1.parent_uuid', '=', 'c2.uuid')
            ->leftJoin('categories as c3', 'c2.parent_uuid', '=', 'c3.uuid')
            ->addSelect(DB::table('characteristic_item')->jsonSubselect(
                table: 'characteristic_item',
                foreignColumn: 'item_uuid',
                localColumn: 'items.uuid',
                fields: ['characteristic_item.value as value', 'characteristics.name as name', 'characteristics.uuid as uuid'],
                join: 'JOIN characteristics ON characteristics.uuid = characteristic_item.characteristic_uuid',
                alias: 'characteristics_json',
                where: 'AND characteristics.is_hide != 1'
            ))
            ->orderByRaw("CONCAT_WS('', c3.default_sort, c2.default_sort, c1.default_sort)");

        return $query;
    }

    public static function priceWithReservedItems(Builder $query, ?string $partneruuid = null): Builder
    {
        $query ??= Item::query();

        $selects = [
            'items.id_1c',
            'items.uuid',
            'items.name',
            'items.category_uuid',
            'items.price_group_uuid',
            'items.more_about',
            'items.equipment',
            'items.apply',
            'items.content',
            'items.factory',
            'items.life_time',
            'items.country',
            'items.barcode',
            'items.cert_name',
            'items.depth',
            'items.width',
            'items.height',
            'items.weight',
            'items.vendor_code',
            'items.guarantee_period',
            'items.codeTNVD',
            'items.category_id_1c',
        ];

        $query
            ->distinct('items.uuid')
            ->availableForPriceWithReservedItems($partneruuid)
            ->select('c1.name as category_name', ...$selects)
            ->groupBy('category_name', ...$selects)
            ->withPricePrices()
            ->withAttributes('is_new_item', 'is_importer', 'is_adjustable')
            ->withDiscounts()
            ->withBrand('name')
            ->withAmounts('amount', 'expected', 'expected_date')
            ->leftJoin('categories as c1', 'items.category_uuid', '=', 'c1.uuid')
            ->leftJoin('categories as c2', 'c1.parent_uuid', '=', 'c2.uuid')
            ->leftJoin('categories as c3', 'c2.parent_uuid', '=', 'c3.uuid')
            ->addSelect(DB::table('characteristic_item')->jsonSubselect(
                table: 'characteristic_item',
                foreignColumn: 'item_uuid',
                localColumn: 'items.uuid',
                fields: ['characteristic_item.value as value', 'characteristics.name as name', 'characteristics.uuid as uuid'],
                join: 'JOIN characteristics ON characteristics.uuid = characteristic_item.characteristic_uuid',
                alias: 'characteristics_json',
                where: 'AND characteristics.is_hide != 1'
            ))
            ->orderByRaw("CONCAT_WS('', c3.default_sort, c2.default_sort, c1.default_sort)");

        return $query;
    }

    public static function clarificationPriceGroups(Collection $items): Collection
    {
        $agreementPriceTypes = AgreementRepository::priceTypesFromItemPriceGroups($items->pluck('price_group_uuid'));
        if (count($agreementPriceTypes) <= 0) {
            return $items;
        }

        $items = $items->keyBy('uuid');

        $itemPriceTypes = DB::table('item_price_type')
            ->select('price_type_uuid', 'item_uuid', 'value')
            ->whereIn('price_type_uuid', $agreementPriceTypes->pluck('price_type_uuid'))
            ->whereIn('item_uuid', $items->keys())
            ->get();

        foreach ($itemPriceTypes as $type) {
            if (!$items->has($type->item_uuid)) {
                continue;
            }

            $item = $items->get($type->item_uuid);
            $priceTypeUuid = $agreementPriceTypes->where('price_group_uuid', $item->price_group_uuid)->first()->price_type_uuid ?? null;
            if ($type->price_type_uuid != $priceTypeUuid) {
                continue;
            }

            $item->price_opt = $type->value;
            $item->price_opt_undiscounted = $type->value;
            $items->put($type->item_uuid, $item);
        }
        unset($item);
        unset($type);

        return $items->values();
    }
}
