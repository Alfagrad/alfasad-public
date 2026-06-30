@props(['header' => false, 'block' => false, 'item' => null])

@if (user()->isCan('createItem', profile()->cart->main()))

    @if (!$header)
        @php
            $discount = $item->discount->suitable();
            $priceWithoutDiscount = $item->price->opt(new SettingsPrice(new SettingsDiscount(false)));
            $priceDWithoutDiscount = $item->price->base();
        @endphp
    @endif

    @if ($header)
        <div
             class="table-middle catalog-lines-section_catalog-name-price {{ $opt_style == 'flex' ? 'hidden catalogue:block' : '' }} js-opt-head hidden break-words">
            Цена BYN с НДС
        </div>
    @endif

    @if (!$header && !$block)
        <div class="table-prices table-middle catalog-item-line_opt-price-block price-types-block js-opt flex-col"
             style="display: {{ $item_line_opt_style }};">

            @if ($item->quality->isCheap() && $item->cheap_original->first())
                <x-item.discounted_price :original="$item->cheap_original->first()->price->opt()"
                                         :base="$priceDWithoutDiscount"
                                         :new="$priceWithoutDiscount">
                </x-item.discounted_price>
            @elseif ($discount->exists)
                @if (request()->path() == 'catalogue/liquidation' && $item->is_adjustable)
                    {{-- @if (request()->routeIs('catalogue.liquidation') && $item->is_adjustable) --}}
                    <div class="catalog-item-line_opt-price">

                        <div class="catalogue:hidden">
                            опт руб
                        </div>
                        {{ $item->price->opt() }}
                    </div>
                @else
                    <div class="catalog-item-line_opt-price">

                        <div class="catalogue:hidden">
                            опт руб
                        </div>

                        <x-item.discounted_price :new="$item->price->opt()"
                                                 :base="$priceDWithoutDiscount"
                                                 :old="$priceWithoutDiscount"></x-item.discounted_price>

                    </div>
                @endif
            @elseif($priceWithoutDiscount != $priceDWithoutDiscount)
                <div class="catalog-item-line_opt-price">
                    <div class="catalogue:hidden">
                        опт руб
                    </div>

                    <x-item.discounted_price :new="$item->price->opt()"
                                             :base="$priceDWithoutDiscount"></x-item.discounted_price>

                </div>
            @else
                <div class="catalog-item-line_opt-price">

                    <div class="catalogue:hidden">
                        опт руб
                    </div>
                    {{ $priceWithoutDiscount }}
                </div>
            @endif

        </div>
    @endif

    @if ($block)

        <x-item.block_around class="color-secondary price-types-block p-sm">

            <x-slot:before>Цена опт</x-slot>

            @if ($item->quality->isCheap() && $item->cheap_original->first())
                <x-item.discounted_price block
                                         :original="$item->cheap_original->first()->price->opt()"
                                         :base="$priceDWithoutDiscount"
                                         :new="$priceWithoutDiscount">
                </x-item.discounted_price>
            @elseif ($discount->exists)
                <x-item.discounted_price block
                                         :old="$priceWithoutDiscount"
                                         :base="$priceDWithoutDiscount">
                    {{ $priceDWithoutDiscount }}
                    <x-slot:new>
                        @foreach ($item->discount->available()->sortBy('volume') as $discount)
                            @php $discountedPrice = $item->price->opt(new SettingsPrice(new SettingsDiscount(true, $discount))); @endphp
                            @if ($item->discount->available()->count() == 1)
                                {{ $discountedPrice }}
                            @else
                                <div class="action-str text-sm"> от {{ $discount->volume }} шт.
                                    {{ $discountedPrice }} </div>
                            @endif
                        @endforeach
                    </x-slot>
                </x-item.discounted_price>
            @elseif($priceWithoutDiscount != $priceDWithoutDiscount)
                <x-item.discounted_price block
                                         :base="$priceDWithoutDiscount"
                                         :new="$priceWithoutDiscount">
                </x-item.discounted_price>
            @else
                {{ $priceWithoutDiscount }}
            @endif

            {{-- @if ($item->quality->isCheap() && $item->cheap_original->first())
                <x-item.discounted_price block
                                         :old="$item->cheap_original->first()->price->opt()"
                                         :new="$priceWithoutDiscount">
                </x-item.discounted_price>
            @elseif ($discount->exists)
                <x-item.discounted_price block
                                         :old="$priceWithoutDiscount">
                    {{ $priceDWithoutDiscount }} руб
                    <x-slot:new>
                        @foreach ($item->discount->available()->sortBy('volume') as $discount)
                            @php $discountedPrice = $item->price->opt(new SettingsPrice(new SettingsDiscount(true, $discount))); @endphp
                            @if ($item->discount->available()->count() == 1)
                                <div class="">{{ $discountedPrice }} руб</div>
                            @else
                                <div class="action-str text-sm"> от {{ $discount->volume }} шт.
                                    {{ $discountedPrice }} руб.</div>
                            @endif
                        @endforeach
                    </x-slot>
                </x-item.discounted_price>
            @elseif()
                {{ $priceWithoutDiscount }} руб
            @endif --}}

            <x-slot:after>с НДС</x-slot>

        </x-item.block_around>

        @if ($discount->exists || $item->spec_price == 1)
            <div class="sticker-line">
                <div class="action-wrapper">
                    @if ($discount->exists)
                        <div class="action-sing">Акция</div>
                    @elseif($item->spec_price == 1)
                        <div class="action-sing spec">Спецпредложение</div>
                    @endif
                </div>
            </div>
        @endif

    @endif

@endif
