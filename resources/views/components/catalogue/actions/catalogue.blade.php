@extends('components.catalogue.actions.base')

@section('mrc')
    @if (!auth()->check())
        <div class="catalogue-titleable">
            <div class="font-normal">МРЦ</div>
            <div class="font-bold text-sm"
                title="МРЦ">
                {{ $mrcWithDiscount }}
            </div>
        </div>
    @endif
    {{-- Скидка --}}
    @if ($isCan())
        <div @class([
            'catalogue-item catalogue-titleable catalogue-priceable',
            'catalogue-double' => $is('spares'),
            'grid' => $cols['markup'],
            'hidden catalogue:grid' => !$cols['markup'],
        ])
             title="Скидка">

            @if ($isCanViewPrice())
                <div class="">Скидка</div>

                <div>{{ $benefit1 }}</div>
            @endif

        </div>

        {{-- МРЦ --}}
        <div @class([
            'catalogue-item catalogue-titleable catalogue-priceable',
            'catalogue-double' => $is('spares'),
            'grid' => $cols['mrc'],
            'hidden catalogue:grid' => !$cols['mrc'],
        ])>

            @if ($isCanViewPrice())

                <div class="">МРЦ</div>

                <div class="">
                    <div @class(['font-bold text-error-dark text-sm' => $isMrcDiscounted()])
                         title="МРЦ">
                        {{ $mrcWithDiscount }}
                    </div>

                    @if ($isMrcDiscounted())
                        <div class="text-stone-400 line-through"
                             title="МРЦ без скидки">{{ $mrcWithoutDiscount }}</div>
                    @endif
                </div>

            @endif

        </div>
    @endif
@overwrite
