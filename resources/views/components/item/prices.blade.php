<div class="m-2 grid w-max grid-cols-[1fr_auto] text-nowrap border">

    @if ($isCan())
        {{-- Персональная цена сегмента --}}
        <div @class([
            'grid grid-cols-[1fr_auto] gap-x-2 p-1',
            'col-span-2' => !$isBenefited(),
        ])>
            <div class="ic flex text-secondary">Перс. цена</div>
            <div class="text-lg font-bold text-main">{{ $optWithDiscount }}</div>
        </div>

        {{-- Базовая Д цена --}}
        @if ($isBenefited())
            <div class="grid grid-cols-[1fr_auto] gap-x-2 p-1">
                <div class="ic flex italic text-gray-400">Выгода {{ $benefit }}%</div>
                <div class="text-lg font-bold text-gray-500 line-through">{{ $optBaseWithoutDiscount }}</div>
            </div>
        @endif
    @endif

    {{-- МРЦ --}}
    <div @class([
        'grid h-fit grid-cols-[1fr_auto] gap-x-2 border-r border-t p-1',
        'col-span-2' => !$rightBlock(),
    ])>
        <div class="ic flex text-secondary">МРЦ</div>
        <div class="font-bold text-gray-500">
            <div @class(['text-gray-500', 'text-main' => $isMrDiscounted()])>{{ $mrWithDiscount }}</div>
            @if ($isMrDiscounted())
                <div class='text-gray-400 line-through'>{{ $mrWithoutDiscount }}</div>
            @endif
        </div>
        @if ($isCan())
            <div class="text-secondary">Наценка</div>
            <div class="font-bold text-gray-500">{{ $markup }}%</div>
        @endif
    </div>

    {{-- До скидки/уценки --}}
    @if ($rightBlock())
        <div class="grid h-fit grid-cols-[1fr_auto] gap-x-2 border-t p-1">
            @if ($isOptDiscounted())
                <div class="italic text-gray-400">До скидки</div>
                <div class="font-bold text-gray-500 line-through">{{ $optWithoutDiscount }}</div>
            @endif
            @if ($optOriginal)
                <div class="italic text-gray-400">До уценки</div>
                <div class="font-bold text-gray-500 line-through">{{ $optOriginal }}</div>
            @endif
        </div>
    @endif

</div>
