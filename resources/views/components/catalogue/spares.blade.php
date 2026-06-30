@props(['items', 'isCan' => user()->isCan('createItem', profile()->cart->main()), 'canViewPrice' => user()->isCan('viewPrice', $items->first()), 'isViewMarkup' => app('isClient')])

<div @class([
    'items grid grid-cols-10',
    'catalogue:grid-cols-[4rem_3rem_3rem_3rem_auto_4rem_4rem_4rem_5rem_5rem]' =>
        $isCan && $isViewMarkup,
    'catalogue:grid-cols-[4rem_3rem_3rem_3rem_auto_4rem_0rem_4rem_5rem_5rem]' =>
        $isCan && !$isViewMarkup,
    'catalogue:grid-cols-[4rem_3rem_3rem_3rem_auto_5rem]' => !$isCan,
])>

    <div class="hidden catalogue:contents">
        <div class="center catalogue-header text-center"></div>
        <div class="center catalogue-header text-center">№ Схемы</div>
        <div class="center catalogue-header text-center">№ В схеме</div>
        <div class="center catalogue-header text-center">Кол-во</div>
        <div class="ic catalogue-header flex">Код / Наименование</div>
        @if ($isCan)
            <div class="center catalogue-header text-center">Цена BYN с НДС</div>
            <div class="center catalogue-header text-center">Скидка</div>
        @endif
        <div class="center catalogue-header text-center">МРЦ BYN</div>
        @if ($isCan)
            <div class="center catalogue-header text-center"></div>
            <div class="center catalogue-header text-center"></div>
        @endif
    </div>

    <div class="catalogue-header center col-span-full grid font-bold catalogue:hidden">Запчасти</div>

    @foreach ($items ?? [] as $item)
        <x-item.image :$item></x-item.image>

        <div class="catalogue-item catalogue-titleable catalogue-center">
            <div class="">№ Схемы</div>
            <div>{{ $schemeNumber ?? 0 }}</div>
        </div>

        <div class="catalogue-item catalogue-titleable catalogue-center">
            <div class="">№ В схеме</div>
            <div>{{ $item->pivot->position }}</div>
        </div>

        <div class="catalogue-item catalogue-titleable catalogue-center">
            <div class="">Кол-во</div>
            <div>{{ $item->pivot->amount }}</div>
        </div>

        <x-item.name class='col-span-6 catalogue:col-span-1'
                     :$item />

        <x-catalogue.actions.spares :$item />

        <div class="catalogue-divider"></div>
    @endforeach
</div>
