{{-- @if (profile()->isDealer()) --}}
<div class="ja ic flex">
    <div class="h-fit bg-breezy text-lg p-sm">
        Код: {{ $item->id_1c }}
    </div>
    <x-item.availability :item="$item"></x-item.availability>
</div>

<div>
    {{-- МРЦ --}}
    <x-item.price-line-item-page title="МРЦ с НДС"
                                 :price="$item->price_mr->withUnits()"
                                 @class([
                                     'jb js-mrc',
                                     'flex' => $cols['mrc'],
                                     'hidden' => !$cols['mrc'],
                                 ]) />
    @if (user()->isCan('createItem', profile()->cart->main()))
        <x-item.price-line-item-page title="ОПТ с НДС"
                                     :price="$item->price_opt->withUnits()"
                                     @class([
                                         'jb js-opt',
                                         'flex' => $cols['opt'],
                                         'hidden' => !$cols['opt'],
                                     ]) />
        <x-item.price-line-item-page title="Скидка"
                                     :price="$item->benefit"
                                     @class([
                                         'jb js-benefit',
                                         'flex' => $cols['benefit'] ?? true,
                                         'hidden' => !($cols['benefit'] ?? true),
                                     ]) />
    @endif
</div>

<div class="grid-x-4">

    {{-- МРЦ --}}

    {{-- <x-item.block_around @class([
        'contents js-mrc',
        'flex' => $cols['mrc'],
        'hidden' => !$cols['mrc'],
    ])>

        <x-slot:before>Цена МРЦ</x-slot>

        <x-slot:content
                class='color-main price-types-block p-sm'>
            <div @class([])
                 title="Минимальная розничная цена">
                {{ $item->price_mr->withUnits() }}
            </div>

            @if ($item->price_mr->compare($item->price_mr_undiscounted))
                <div class="line-through"
                     title="Минимальная розничная цена без скидки">
                    {{ $item->price_mr_undiscounted->withUnits() }}</div>
            @endif
        </x-slot>

        <x-slot:after>с НДС</x-slot>

    </x-item.block_around> --}}

    {{-- Наценка --}}
    {{-- <x-item.block_around @class([
        'contents js-markup',
        'flex' => $cols['markup'],
        'hidden' => !$cols['markup'],
    ])>

        <x-slot:before>Наценка<br>дилера</x-slot>

        <x-slot:content
                class='color-breezy price-types-block p-sm'>
            <div @class([])
                 title="Наценка дилера, %">
                {{ $item->markup }}
            </div>

        </x-slot>

        <x-slot:after>%</x-slot>

    </x-item.block_around> --}}

    {{-- Оптовая цена --}}
    {{-- @if (user()->isCan('createItem', profile()->cart->main()))
        <x-item.block_around @class([
            'contents js-opt',
            'flex' => $cols['opt'],
            'hidden' => !$cols['opt'],
        ])>

            <x-slot:before>Цена опт</x-slot>

            <x-slot:content
                    class='color-secondary price-types-block p-sm'>

                <div @class([])
                     title="Персональная цена">
                    {{ $item->price_opt->withUnits() }}
                </div>

            </x-slot>

            <x-slot:after>с НДС</x-slot>

        </x-item.block_around>
    @endif --}}

    @if (auth()->check())
        {{-- <x-item.block_around @class([
            'contents js-benefit',
            'flex' => $cols['benefit'] ?? true,
            'hidden' => !($cols['benefit'] ?? true),
        ])>

            <x-slot:before>{{ $item->benefit->title }}</x-slot>

            <x-slot:content
                    class='color-breezy price-types-block p-sm'>
                <div @class([])
                     title="{{ $item->benefit->title }}">
                    {{ $item->benefit->value }}
                </div>

            </x-slot>

            <x-slot:after>{{ $item->benefit->unit }}</x-slot>

        </x-item.block_around> --}}

        {{-- Остаток --}}

        <x-item.block_around class="contents">

            <x-slot:before>Кол-во:</x-slot>

            <x-slot:content>
                <livewire:count :item="profile()->cart->main()->items($item->uuid)->first() ?? $item" />
            </x-slot>

            <x-slot:after>шт.</x-slot>

        </x-item.block_around>
    @endif

</div>
{{-- @endif --}}
