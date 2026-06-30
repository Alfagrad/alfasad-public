@props(['header' => false, 'block' => false, 'item' => null])

@php
    $can = user()->isCan('createItem', profile()->cart->main());
    if (!$header) {
        $mrPriceWithoutDiscount = $item->price->mr(new SettingsPrice(new SettingsDiscount(false)));
        $mrPriceWithDiscount = $item->price->mr();

        //$mrPriceWithoutDiscount = $item->price->mr()->rub()->__invoke();
        //$mrPriceWithDiscount = $item->price->discounted_mr()->__invoke();
    }
@endphp

@if ($header)

    @if ($can)
        <div class="table-middle catalog-lines-section_catalog-name-percent {{ $purcent_style == 'block' ? 'md:block' : '' }} js-purcent-head hidden break-words"
             style="display: {{ $purcent_style }};">
            Наценка дилера, %
        </div>
    @endif

    <div class="table-middle catalog-lines-section_catalog-name-mr {{ $mr_style == 'block' ? 'md:block' : '' }} js-mr-head hidden break-words"
         style="display: {{ $mr_style }};">
        @guest
            Цена с НДС
        @else
            МРЦ BYN
        @endguest

    </div>
@endif

@if (!$header && !$block)

    @if ($can)
        <div class="table-prices table-middle js-purcent"
             style="display: {{ $item_line_purcent_style }};">
            <div>

                @if ($item->quality->isNew())
                    <div class="catalogue:hidden">%</div>
                    {{-- Если уцененный товар, не выводим! --}}
                    {{ $item->markup }}%
                @endif

            </div>
        </div>
    @endif

    <div class="table-prices table-middle js-mr price-types-block"
         style="display: {{ $item_line_mr_style }};">

        @if ($item->quality->isNew())
            {{-- Если уцененный товар, не выводим! --}}

            <div>

                <div class="catalogue:hidden">мрц руб</div>

                @if (request()->path() == 'catalogue/liquidation' && $item->is_adjustable)
                    {{ $mrPriceWithDiscount }}
                @else
                    @if ($item->price->can_mrc_discountable()->compare())
                        <x-item.discounted_price :new="$mrPriceWithDiscount"
                                                 :old="$mrPriceWithoutDiscount"></x-item.discounted_price>
                    @else
                        {{ $mrPriceWithoutDiscount }}
                    @endif
                @endif

            </div>
        @endif

    </div>
@endif

@if ($block)
    @if ($item->quality->isNew())
        <x-item.block_around class="color-main price-types-block p-sm">

            <x-slot:before>Цена МРЦ</x-slot>

            @if ($item->price->can_mrc_discountable()->compare())
                <div>
                    <x-item.discounted_price block
                                             :new="$mrPriceWithDiscount"
                                             :old="$mrPriceWithoutDiscount"></x-item.discounted_price>
                </div>
            @else
                {{ $mrPriceWithoutDiscount }} руб
            @endif

            <x-slot:after>с НДС</x-slot>

        </x-item.block_around>
    @endif
@endif
