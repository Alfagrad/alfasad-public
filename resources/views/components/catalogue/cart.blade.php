@props(['title' => null, 'items' => collect([]), 'isClient' => profile()->role->isClient()])

@if ($items->count() > 0)

    @if ($title)
        <h3 class="col-span-full mb-2 mt-4 text-xl font-bold">{{ $title }}</h3>
    @endif

    <div
         {{ $attributes->class([
                 'grid',
                 'lg:grid-cols-[3rem_4rem_auto_5rem_5rem_5rem_6rem_5rem_5rem_6rem_3rem]',
                 'catalogue:grid-cols-[2rem_4rem_auto_5rem_4rem_5rem_5rem_4rem_5rem_5rem_2rem]',
                 'grid-cols-8',
             ])->merge(['class' => $attributes->get('class')]) }}>

        <div class="center catalogue-header text-center">
            @if ($isClient)
                <input wire:model.live='isCartItemsSelectedFull'
                       type="checkbox"
                       title="Выбрать все">
            @endif
        </div>
        <div class="center catalogue-header col-span-2 text-center catalogue:col-span-1"></div>
        <div class="ic catalogue-header col-span-5 flex catalogue:col-span-1">Код / Наименование</div>
        <div class="center catalogue-header hidden text-center catalogue:flex">
            @if ($isClient)
                Цена BYN с НДС
            @endif
        </div>
        <div class="center catalogue-header hidden text-center catalogue:flex">
            @if ($isClient)
                Скидка / Надбавка
            @endif
        </div>
        <div class="center catalogue-header hidden text-center catalogue:flex">
            @if ($isClient)
                Цена рассчетная
            @endif
        </div>
        <div class="center catalogue-header hidden text-center catalogue:flex"></div>
        <div class="center catalogue-header hidden text-center catalogue:flex">Вес</div>
        <div class="center catalogue-header hidden text-center catalogue:flex">
            @if ($isClient)
                Итого
            @endif
        </div>
        <div class="center catalogue-header hidden text-center catalogue:flex"></div>
        <div class="center catalogue-header hidden text-center catalogue:flex"></div>

        @forelse ($items as $itemOrder)
            <div class="cart-item contents">
                <div class="catalogue-item catalogue-center">
                    @if ($isClient)
                        <input type="checkbox"
                               class='cart-bulk'
                               value="{{ $itemOrder->item->uuid }}">
                    @endif
                </div>

                <x-item.image class='col-span-2 catalogue:col-span-1'
                              :item="$itemOrder->item" />

                <x-item.name class='col-span-5 catalogue:col-span-1'
                             :item="$itemOrder->item"
                             :showAnalogues="false" />

                <x-catalogue.actions.cart :$itemOrder
                                          :$isClient />

                <div class="catalogue-divider mb-8 catalogue:mb-0"></div>
            </div>
        @empty
            <div class="col-span-full p-8 text-center text-3xl uppercase text-main">
                Корзина пуста
            </div>
        @endforelse

    </div>

@endif

@vite(['resources/js/item_price_tags_toggle.js'])
