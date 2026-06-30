<?php

namespace App\Models\Mutators\Item;

use App\Enums\SelectionItemTypes;
use App\Models\Discount;
use App\Models\DiscountCondition;
use App\Models\DiscountValue;
use App\Models\Item;
use Illuminate\Support\Collection;
use stdClass;

class DiscountMutator
{

    // private ?stdClass $discounts = null;
    private ?Collection $discounts = null;
    private ?Discount $discount = null;

    public function __construct(private Item $item) {}

    /**
     * Получаем скидки доступные в зависимости от сегмента партнера и количества товара в корзине
     *
     * @param integer $volume
     * @return Collection
     */
    public function available(?int $volume = null): Collection|stdClass
    {
        if ($this->discounts) {
            return $this->discounts;
        }

        /** Получаем скидки товара и скидки непривязанные ни к одному товару(на все товары) */
        // $discounts = $this->item->disc->merge(app('DiscountsForAll'));
        $discounts = $this->item->disc;
        $discounts->transform(function (Discount $discount): Discount {
            $discount->setRelation('conditions', collect($discount->conditions_json ?? []));
            $discount->setRelation('values', collect($discount->values_json ?? []));
            return $discount;
        });

        /* Фильтруем скидки в зависимости от сегмента партнера и количества в корзине */
        // $discounts = $discounts->filter(
        //     fn(Discount $discount): bool =>  $discount->conditions->count() <= 0 || $discount->conditions->filter(
        //         fn(array $condition): bool => empty($condition['segment_partner_uuid']) || in_array($condition['segment_partner_uuid'], profile()->segments)
        //     )->count() > 0
        // );

        /** Фильтруем скидки типу отбора (для всех, на сегмент товара, на конкретные товары) */
        $discounts = $discounts->filter(fn(Discount $discount): bool => SelectionItemTypes::from($discount->selection_item_type)->filter($discount, $this->item));

        /* Фильтруем скидки в зависимости от количества в корзине */
        $cartVolume = $this->item->pivot->count ?? 0;

        $discounts = $discounts->filter(function (Discount $discount) use ($cartVolume) {
            $minVolume = $discount->conditions->min('one_time_sales_volume');

            return $minVolume === null || $cartVolume >= $minVolume;
        });

        /*
         * Фильтруем значения % скидок по вхождению в ценовую группу
         * сортируем значения % скидок от самой выгодной
         * сортируем скидки от самой выгодной
         * группируем по количеству разовой покупки
         * берем первую самую выгодную для каждого количества разовой покупки
         */
        $discounts = $discounts->map(
            fn(Discount $discount): Discount => $discount->setRelation('values', $discount->values->filter(
                fn(DiscountValue $value): bool => $value->price_group_uuid === $this->item->price_group_uuid
            ))
        )->map(
            fn(Discount $discount): Discount => $discount->setRelation('values', $discount->values->sortByDesc('value'))
        )->sortByDesc(
            fn(Discount $discount): float => $discount->values->max('value') ?? 0
        )->groupBy(
            fn(Discount $discount): string => $discount->conditions->min('one_time_sales_volume') ?? 0
        )->map(fn(Collection $discounts): Discount => $discounts->first());

        $this->discounts = $discounts;

        return $discounts;
    }

    public function suitable(?int $volume = null): Discount
    {
        // if ($this->discount) {
        //     return $this->discount;
        // }
        $discounts = $this->discounts ?? $this->available($volume);
        if ($volume) {
            $discounts = $discounts->filter(fn(Discount $discount): bool => $discount->volume <= $volume);
            $discounts = $discounts->sortByDesc('value');
        } else {
            $discounts = $discounts->sortBy('volume');
        }
        $this->discount = $discounts->first() ?? new Discount;

        return $this->discount;
    }

    public function canShowDiscountPrices(): bool
    {
        return match (true) {
            $this->item->is_adjustable && request()->path() == 'catalogue/liquidation' => false,
            default => true
        };
    }
}
