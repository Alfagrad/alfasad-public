@props(['header' => false, 'block' => false, 'item' => null, 'isAuth' => false, 'showAnalogues' => true])

@use('App\Support\Factories\PriceValueObjectFactory')

<div {{ $attributes->class(['catalogue-item catalog-item-line_name-block']) }}>

    <a href="{{ route('item.index', $item->id_1c) }}"
       class="catalog-item-line_item-name mr-2">

        <span class="mr-4">
            {{ $item->id_1c }}
        </span>

        <span class="catalog-item-line_name">

            <span class="name">{{ $item->name }}</span>

        </span>

    </a>

    {{-- Регулируемый --}}
    @if ($item->hasAdjustable())
        <x-item.adjustable></x-item.adjustable>
    @endif

    {{-- SinglePower --}}
    @if ($item->characteristic->isSinglePower())
        <a href="{{ route('catalogue.single-power', ['single-power' => 'single-power']) }}"
           class="">
            <img src="/storage/icons/single_power_small.png"
                 class='cat_ico mb-[-3px]'
                 alt="SinglePower"
                 title="SinglePower">
        </a>
    @endif

    {{-- Схемы --}}
    @if ($item->schemes_count > 0)
        <a href="{{ route('item.index', $item->id_1c) . '#item-spares' }}"
           title='Запчасти'>
            <img class="grayscale-btn inline-block h-4 align-middle"
                 src="{{ asset('assets/img/shesternia_ico.png') }}"
                 alt="">
        </a>
    @endif

    {{-- Видео --}}
    @if ($item->video)
        <a href="{{ route('item.index', $item->id_1c) . '#slide-video' }}" title="видео о товаре">
            <img class="inline-block h-4 align-middle" src="{{ asset('assets/img/youtube_ico.png') }}">
        </a>
    @endif

    {{-- Акция --}}
    @if (user()->isCan('createItem', profile()->cart->main()) && $item->discount->canShowDiscountPrices())
        @foreach ($item->discount->available()->sortBy('volume') ?? collect() as $discount)
            <div class=""
                 style="color: red;">
                от {{ $itemDiscountAmount ?? $discount->volume }} шт
                {{ PriceValueObjectFactory::byDiscount($item, $discount) }}
                руб
            </div>
        @endforeach
    @endif

    {{-- Товара нет в наличии --}}
    {{-- @if (!profile()->type->guest() && !$item->amount->exists() && !$item->expected_date->isExpected())
        <div class="font-bold">Уточните наличие этой позиции у Вашего менеджера !
        </div>
    @endif --}}

    {{-- Товар ожидается --}}
    {{-- @if (!profile()->type->guest() && $item->expected_date->isExpected())
        <div class="font-bold">Указанная дата поступления носит ориентировочный
            характер !</div>
    @endif --}}

    {{-- Аналоги --}}
    @if ($item->analogue_container && $item->analogues->count() > 0 && $showAnalogues)
        <x-item.dropdown title="Аналоги ({{ $item->analogues->count() }}):">
            <x-item.sub_items :items="$item->analogues"></x-item.sub_items>
        </x-item.dropdown>
    @endif

    {{-- Уценка --}}
    @if ($item->cheaps->count() > 0)
        <x-item.dropdown title="Уценка ({{ $item->cheaps->count() }}):">
            <x-item.sub_items :items="$item->cheaps"></x-item.sub_items>
        </x-item.dropdown>
    @endif

</div>

@if (false)

    @if ($header)
        <x-catalogue.headers.parts.name></x-catalogue.headers.parts.name>
    @endif

    @if (!$header && !$block)
        <div class="catalogue-item table-grow catalog-item-line_name-block-wrapper">

            <div class="catalog-item-line_name-block">

                <a href="{{ route('item.index', $item->id_1c) }}"
                   class="catalog-item-line_item-name mr-2">

                    <span class="mr-4">
                        {{ $item->id_1c }}
                    </span>

                    <span class="catalog-item-line_name">
                        <span class="name">{{ $item->name }}</span>
                    </span>

                </a>

                @if ($item->hasAdjustable())
                    <x-item.adjustable></x-item.adjustable>
                @endif

                @if ($item->segment->isProductOfTheYear())
                    <img src="/storage/icons/product_of_the_year_ico.png"
                         class='cat_ico mb-[-3px]'
                         alt="Продукт года"
                         title="Продукт года">
                @endif

                @if ($item->characteristic->isSinglePower())
                    <a href="{{ route('catalogue.single-power', ['single-power' => 'single-power']) }}"
                       class="">
                        <img src="/storage/icons/single_power_small.png"
                             class='cat_ico mb-[-3px]'
                             alt="SinglePower"
                             title="SinglePower">
                    </a>
                @endif

                @if ($item->segment->isHdLine())
                    <a href="{{ route('catalogue.hdline', ['hdline' => 'hdline']) }}"
                       class="">
                        <img src="/storage/icons/hd_line_ico.svg"
                             class='cat_ico mb-[-3px]'
                             alt="HD Line"
                             title="HD Line">
                    </a>
                @endif

                @if ($item->is_importer == 1)
                    <div class="cat_ico">
                        <div class="importer"
                             title="Первый импортер">1</div>
                    </div>
                @endif

                @if ($item->video)
                    <a class="js_video_link"
                       title="Смотреть видео о товаре на Youtube"
                       video="{{ $item->video }}">
                        <img class="grayscale-btn inline-block h-4 align-middle"
                             src="{{ asset('assets/img/youtube_ico.png') }}"
                             alt="">
                    </a>
                @endif

                @if ($item->guides->count())
                    @foreach ($item->guides as $guide)
                        <a href="{{ asset('storage/ut_1c8/item-guides/' . $item->id_1c . '/' . $guide->file) }}"
                           title="Скачать руководство по эксплуатации"
                           target="_blank">
                            <img class="grayscale-btn inline-block h-4 align-middle"
                                 src="{{ asset('assets/img/doc_ico.png') }}"
                                 alt="">
                        </a>
                    @endforeach
                @endif

                @if ($isAuth || true)
                    <a href="{{ route('pricetag.create', [$item->id_1c]) }}"
                       title="Сформировать ценник"
                       target="_blank">
                        <img class="grayscale-btn inline-block h-4 align-middle"
                             src="{{ asset('assets/img/price_tag_ico.png') }}"
                             alt="">
                    </a>
                @endif

                @if ($item->schemes_count > 0)
                    <a href="{{ route('item.index', $item->id_1c) . '#item-spares' }}"
                       title='Запчасти'>
                        <img class="grayscale-btn inline-block h-4 align-middle"
                             src="{{ asset('assets/img/shesternia_ico.png') }}"
                             alt="">
                    </a>
                @endif

                {{-- Акции --}}
                @if (user()->isCan('createItem', profile()->cart->main()))
                    @foreach ($item->discount->available()->sortBy('volume') ?? collect() as $discount)
                        <div class=""
                             style="color: red;">
                            от {{ $discount->volume }} шт
                            {{ $item->price->opt(new SettingsPrice(new SettingsDiscount(discount: $discount))) }}
                            {{-- {{ nds($item->price->discount(discount: $discount)->discounted())->__invoke() }} --}}
                            руб
                        </div>
                    @endforeach
                @endif

                @yield('check-amount')

                @if (!profile()->type->guest() && !$item->amount->exists() && !$item->expected_date->isExpected())
                    <div class="font-bold">Уточните наличие этой позиции у Вашего менеджера !
                    </div>
                @endif

                @if (!profile()->type->guest() && $item->expected_date->isExpected())
                    <div class="font-bold">Указанная дата поступления носит ориентировочный
                        характер !</div>
                @endif

                @if ($item->analogue_container && $item->analogues->count() > 0)
                    <x-item.dropdown title="Аналоги ({{ $item->analogues->count() }}):">
                        <x-item.sub_items :items="$item->analogues"></x-item.sub_items>
                    </x-item.dropdown>
                @endif

                @if ($item->cheaps->count() > 0)
                    <x-item.dropdown title="Уцененные товары (торг):"
                                     :showMore="$item->cheaps->count() - 2">
                        @php
                            $cheaps = $item->cheaps->splice(0, 2);
                        @endphp
                        <x-slot:opened>
                            <x-item.sub_items :items="$cheaps"></x-item.sub_items>
                        </x-slot>
                        <x-item.sub_items :items="$item->cheaps"></x-item.sub_items>
                    </x-item.dropdown>
                @endif

            </div>

            {{ $slot }}

        </div>
    @endif

@endif
