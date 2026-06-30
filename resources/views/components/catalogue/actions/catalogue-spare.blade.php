@extends('components.catalogue.actions.base')
@auth
    @php
        $discount = $item->price->mr() 
            ? (floatval($item->price->mr()) - floatval($item->price_opt->withUnits())) / floatval($item->price->mr()) * 100
            : 0;
    @endphp
@endauth

@section('mrc')
    <div class="spare__item-prices">
        {{-- Скидка --}}
        @if ($isCanViewPrice())
            <div @class([
                'catalogue-item catalogue-titleable catalogue-priceable',
                'catalogue-double' => $is('spares'),
                'spare__item-discount',
            ])
                title="Скидка">

                @if ($isCanViewPrice())
                    <div class="">Скидка</div>
                    <div>{{ round($discount) }} %</div>
                @endif

            </div>
        @endif
    
        {{-- МРЦ --}}
        <div @class([
            'catalogue-item catalogue-titleable catalogue-priceable',
            'catalogue-double' => $is('spares'),
            'spare__item-mrc',
        ])>
        <div class="">МРЦ</div>

            <div>
                <div title="МРЦ">
                    {{ $item->price->mr() }}
                </div>
            </div>
        </div>
        
        @if (user()->isCan('viewPrice', $item))
            <div class="spare__item-opt">
                {{-- Персональная цена --}}
                <div title="Персональная цена">{{ $item->price_opt->withUnits() }}</div>
            </div>
        @endif
    </div>
@overwrite