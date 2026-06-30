@props(['isClient' => profile()->role->isClient(), 'isService' => profile()->role->isService()])

{{-- Оптовая --}}
@if ($isCan() && request()->route()->getName() !== 'catalogue.spare-parts')
    <div @class([
        'catalogue-priceable' => app('isCanBuy'),
        'catalogue-item catalogue-titleable  flex-col',
        'catalogue-double' => $is('cart') || $is('spares'),
        'grid' => $cols['opt'],
        'hidden catalogue:grid' => !$cols['opt'],
    ])
         {{-- @style(['display:none' => !$cols['opt']]) --}}
         title='Цена BYN с НДС'>
        @if (user()->isCan('viewPrice', $item))
            <div class="">Цена</div>
            <div>
                {{-- Персональная цена --}}
                <div @class([
                    'font-bold text-error-dark text-sm' => $isOptDiscounted(),
                ])
                     title="Персональная цена">{{ $optWithDiscount }}</div>

                @if ($isOptDiscounted())
                    {{-- Выгода --}}
                    {{-- 23.04.2025 Закомментировано по указанию Михаила --}}
                    {{-- <div class="benefit text-success"
                     data-benefit="{{ $benefit() }}"
                     data-benefit-rub="{{ $benefitRub() }}"
                     title="Выгода">{{ $benefit() }}%</div> --}}
                    {{-- Базовая Д цена --}}
                    <div class="text-stone-400 line-through"
                         title="Цена без скидки">{{ $optWithoutDiscount }}</div>
                @endif
            </div>
        @endif
    </div>
@endif

{{-- МРЦ --}}
@yield('mrc')

{{-- Рассчетная стоимость в корзине --}}
@yield('calculated')

{{-- Корзина --}}
@if ($isCan())
    <div @class([
        'catalogue-item catalogue-center space-y-1',
        'catalogue-double' => $is('cart') || $is('spares'),
        'bg-green-50' =>
            request()->routeIs('catalogue.index') &&
            $item->segment->isLiquidation(),
        'spare__item-add-to-cart'
    ])>

        @if (user()->isCan('viewCount', $item))
            <livewire:count :cartId="$cartId"
                            :item="profile()
                                ->cart->get($cartId ?? null)
                                ->items->get($item->uuid) ?? $item"
                            :price="$item->price_opt->price()"
                            {{-- :key="'count-' . $cartId . '-' . $item->uuid" /> --}}
                            :key="'count-' . $item->uuid . uniqid()" />
        @endif

        @if (!$isService)
            <div x-data="{ show: false }"
                 class="center catalog-item-line_expensive-block_ hidden">
                <div @click="$dispatch('feedback-show', {type:'{{ $feedbacks::WantCheaper }}', itemUuid:'{{ $item->uuid }}'})"
                     title="Если дорого, нажми!"
                     class="catalog-item-line_expensive-link"
                     data-item_id="{{ $item->id }}"
                     data-item_name="{{ $item->name }}">
                    !
                </div>
            </div>
        @endif

    </div>
@endif

@yield('weight')

@yield('sum')

{{-- Наличие --}}
@if ($isCan())
    <div @class([
        'catalog-item-line_availability-block catalogue-item catalogue-center',
        'catalogue-double' => $is('cart') || $is('spares'),
        'bg-green-50' =>
            request()->routeIs('catalogue.index') &&
            $item->segment->isLiquidation(),
    ])>
        @if ($isClient)
            <div class="{{ $item->amount->styles() }} ic flex-y"
                 title="{{ $item->amount }}">
                @can('viewAmount', $item)
                    @if ($item->amount->exists())
                        <span class="hidden sm:block">{{ $item->logisticStage() ? '' : $item->amount->title() }}</span>
                    @else
                        <span class="hidden sm:block" title="Ожидаемая дата поступления">{{ $item->logisticStage() ? $item->logisticStage() : 'Нет проектов'}}</span>
                    @endif
                @else
                    <span class="hidden sm:block" title="Ожидаемая дата поступления">{{ $item->amount->title() }}</span>
                @endcan
                <strong>
                    {{ $item->amount->exists() ? $item->amount : $item->expected_date }}
                    {{ $item->amount->exists() ? $item->amount->unit : '' }}
                </strong>
            </div>
        @endif
    </div>
@endif

@yield('actions')
