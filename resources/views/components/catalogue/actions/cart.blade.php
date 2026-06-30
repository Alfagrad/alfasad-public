@props(['isClient' => profile()->role->isClient()])

@extends('components.catalogue.actions.base', compact('isClient'))

@section('calculated')

    <div @class([
        'catalogue-priceable' => $isClient,
        'catalogue-item catalogue-titleable grid  catalogue-double',
    ])>
        @if ($isClient)
            <div class="">Дельта</div>
            <div class="">{{ $itemOrder->discount ?? 0 }}%</div>
        @endif
    </div>
    <div @class([
        'catalogue-priceable' => $isClient,
        'catalogue-item catalogue-titleable grid catalogue-double js-calculated-price',
    ])>
        @if ($isClient)
            <div class="">Рассчет.</div>
            <div class="">{{ $itemOrder->item_price }}</div>
        @endif
    </div>

@overwrite

@section('weight')

    <div @class([
        'catalogue-item catalogue-titleable catalogue-center catalogue-double js-weight',
    ])
         data-weight="{{ $item->weight }}">
        <div class="">Вес</div>
        <div class="">{{ $item->weight->value * ($itemOrder->item_count ?? 1) }}</div>
    </div>

@overwrite

@section('sum')

    <div @class([
        'catalogue-priceable' => $isClient,
        'catalogue-item catalogue-titleable catalogue-center  catalogue-double ',
    ])>
        @if ($isClient)
            <div class="">Итого</div>
            <div class="">
                <div class="js-calculated-sum-price">{{ $itemOrder->item_sum_price }}</div>
                <div class="js-benefit hidden">{{ $benefitRubSum($itemOrder->item_count) }}</div>
                @if ($itemOrder->is_less_min)
                    <div class="text-center text-xs text-error-dark">Сумма менее
                        {{ price(config('settings.min_cart_to_order')) }} руб.
                    </div>
                @endif
            </div>
        @endif
    </div>

@overwrite

@section('actions')

    <livewire:cart.item-delete :uuid="$item->uuid"
                               :$cartId />

    {{-- <div @class(['catalogue-item catalogue-center catalogue-double'])>
        <div wire:click="delete('{{ $item->uuid }}')"
             class="table-small">
            <span
                  class="center h-4 w-4 rotate-45 cursor-pointer rounded-full border border-main text-xl text-main hover:opacity-80">+</span>
        </div>
    </div> --}}

@overwrite
