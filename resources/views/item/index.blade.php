@extends('layouts.wide')

@section('content')

    @php
        // невидимость акционной строки в режиме МРЦ
        if (isset($_COOKIE['mr_state']) && isset($_COOKIE['opt_state']) && isset($_COOKIE['purcent_state'])) {
            if ($_COOKIE['mr_state'] == 1 && $_COOKIE['opt_state'] == 0 && $_COOKIE['purcent_state'] == 0) {
                $action_string_style = 'none';
            } else {
                $action_string_style = 'inline';
            }
        } else {
            $action_string_style = 'inline';
        }

        // если нет параметра упаковки, ставим 1
        if (intval($item->packaging)) {
            $packaging = intval($item->packaging);
        } else {
            $packaging = 1;
        }
    @endphp

    <div x-data="{ tab: location.hash.replace('#', '') || 'more', showConsumables: false }"
         x-init="
            $watch('tab', value => { 
                if (value === 'item-spares') {
                    $dispatch('load-spares', { itemId1c: '{{ $item->id_1c }}' })
                }
            });
            
            if (location.hash == '#item-spares') {
                $dispatch('load-spares', { itemId1c: '{{ $item->id_1c }}' })
            }
        "
         class="item-page grid-area-e">
        <div class="container space-y-2">

            <x-breadcrumbs :category="$item->category"></x-breadcrumbs>

            <div class="item-page_name">

                <div class="name">
                    {{ $item->name }}
                    {{ $item->vendor_code ? 'Артикул: ' . $item->vendor_code : '' }}
                    @if ($item->hasAdjustable())
                        <x-item.adjustable :big="true"></x-item.adjustable>
                    @endif

                </div>

                @if (trim($item->discount_str) && $discount_str)
                    <span class="js-action-string"
                          style="color: red; display: {{ $action_string_style }};">
                        {{ $discount_str }}
                    </span>
                @endif

            </div>

            <section class="item-page_info-block_ grid grid-cols-1 gap-8 2xl:grid-cols-7">

                <x-item.image_page :$item
                                   class="col-span-3" />

                <div class="col-span-4 grid grid-cols-1 gap-8 grid-areas-item-small sm:grid-areas-item-big 2xl:grid-cols-2">
                    <div class="jb flex flex-col grid-area-a">
                        <div class="space-y-12">
                            @if ($item->characteristics->count() > 0)
                                <x-item.characteristics :characteristics="$item->characteristics" />
                            @endif
                            @if ($item?->forget_buy)
                                <a href="#consumables"
                                   x-on:click="$dispatch('load-consumables')"
                                   @click="showConsumables = !showConsumables"
                                   class="jb accent-border to_consumables arrow-right ic hover-opacity bg-stone-lightest flex-x-2 p-sm">
                                    <div class="mr-8">
                                        <div class="uppercase text-main">Расходные материалы</div>
                                        <div class="text-left text-sm">Для данного товара</div>
                                    </div>
                                </a>
                            @endif

                        </div>
                    </div>

                    <x-item.right_page :$item
                                       class='grid-area-b' />

                </div>
            </section>

            <section class="item-page_products-block"
                     id="js-spares-view"
                     data-spares-link="{{ $spares_link }}">

                <div class="buttons">

                    <div @click="tab='more'"
                         :class="tab === 'more' ? 'active' : ''"
                         class="clap clap-about">
                        Подробнее о товаре
                    </div>

                    @if ($item->schemes->count() > 0)
                        <div @click="tab='item-spares'"
                             :class="tab === 'item-spares' ? 'active' : ''"
                             id="item-spares"
                             class="clap clap-spare">
                            Запчасти
                        </div>
                    @endif

                    @if ($services->count())
                        <div class="clap clap-services">
                            Работы
                        </div>
                    @endif

                    @if ($item->spare_items()->count() > 0)
                        <div @click="tab='fit'"
                             class="clap clap-comes-to"
                             :class="{ 'active': tab==='fit' }">
                            Подходит к...
                        </div>
                    @endif

                </div>

                <div x-show="tab==='more'"
                     x-transition
                     class="item-page_down-block js-down-block block-about">

                    @include('item.about', [
                        'opt_style' => $opt_style,
                        'purcent_style' => $purcent_style,
                        'mr_style' => $mr_style,
                    ])

                </div>

                @if ($item->schemes->count() > 0)
                    <div x-show="tab==='item-spares'"
                         x-transition
                         x-cloak
                         class="1item-page_down-block js-down-block block-spare">

                            <livewire:item-spares />

                    </div>
                @endif

                @if ($item->spare_items()->count() > 0)
                    <div x-show="tab==='fit'"
                         x-transition
                         x-cloak
                         class="1item-page_down-block js-down-block block-spare flex-y-2 p-md-square">

                        @php
                            $fit_in = $item->spare_items()->get();
                        @endphp

                        @foreach ($fit_in as $fit_in_item)
                            <a href="{{ route('item.index', [$fit_in_item->id_1c]) }}"
                               class="link">{{ $fit_in_item->name }}</a>
                        @endforeach

                    </div>
                @endif

            </section>

            @if ($item?->analogue_container_uuid)
                <div x-data="{
                        showAnalogues: false,
                    }" 
                    class="m-0"
                >
                    <button 
                        x-show="!showAnalogues"
                        @click="showAnalogues = !showAnalogues"
                        x-on:click="$dispatch('load-analogues')"
                        class="button__with-arrow">
                        <span>Аналоги:</span>
                        @include('svg.phones_arrow_ico')
                    </button>
                    <div x-show="showAnalogues">
                        <livewire:item-analogues :itemId="$item->id_1c" />
                    </div>
                </div>
            @endif


            @if ($item?->forget_buy)            
                <div>
                    <button 
                        id="consumables"
                        x-show="!showConsumables"
                        @click="showConsumables = !showConsumables"
                        x-on:click="$dispatch('load-consumables')"
                        class="button__with-arrow">
                        <span>Расходные материалы:</span>
                        @include('svg.phones_arrow_ico')
                    </button>
                    <div x-show="showConsumables">
                        <livewire:item-consumables :itemId="$item->id_1c" />
                    </div>
                </div>
            @endif

            @if ($item?->buy_with)
                <div x-data="{
                        showBuyWithProducts: false,
                    }" 
                    class="m-0"
                >
                    <button 
                        x-show="!showBuyWithProducts"
                        @click="showBuyWithProducts = !showBuyWithProducts"
                        x-on:click="$dispatch('load-buy-with-products')"
                        class="button__with-arrow">
                        <span>С этим товаром покупают:</span>
                        @include('svg.phones_arrow_ico')
                    </button>
                    <div x-show="showBuyWithProducts">
                        <livewire:item-buy-with-products :itemId="$item->id_1c" />
                    </div>
                </div>
            @endif

        </div>
    </div>

    {{-- Всплывающее окно видео Youtube --}}
    @include('includes.popups.youtube')

@endsection

@section('css')
    @parent

    @vite(['resources/scss/jquery.fancybox.scss'])
@endsection

@vite(['resources/js/jquery.cookie.js', 'resources/js/jquery.fancybox.js', 'resources/js/blowup.js', 'resources/js/picture_zoom.js', 'resources/js/item_card_img.js', 'resources/js/youtube.js', 'resources/js/item_price_tags_toggle.js', 'resources/js/catalog_items_toggler.js'])


