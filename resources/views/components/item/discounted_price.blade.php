@props([
    'old' => null,
    'new' => null,
    'base' => null,
    'original' => null,
    'through' => true,
    'block' => false,
    'catalogue' => true,
])

@php
    if ($block) {
        $catalogue = false;
    }

@endphp

@if ($block)
    <div class="price-type h-0 overflow-hidden text-sm transition-height">Персональная цена</div>
    <div title="Персональная цена">
        {{ $new }} руб
    </div>

    @if ($base && $base != $old && $base != bladeContentOrValue($new))
        <div class="price-type h-0 overflow-hidden text-sm transition-height">Общая цена</div>
        <div @class(['line-through' => $through])
             title="Общая цена">
            {{ $base }} руб
        </div>
    @endif

    @if ($original)
        <div class="price-type h-0 overflow-hidden text-sm transition-height">Цена до уценки</div>
        <div @class(['line-through' => $through])
             title="Цена до уценки">
            {{ $original }} руб
        </div>
    @endif

    @if ($old)
        <div class="price-type h-0 overflow-hidden text-sm transition-height">Цена без скидки</div>
        <div @class(['line-through' => $through])
             title="Цена без скидки">
            {{ $old }} руб
        </div>
    @endif
@endif

@if ($catalogue)
    <div class="price-type h-0 overflow-hidden text-xxs text-secondary transition-height">Перс. цена</div>
    <div class="text-sm font-bold text-error-dark"
         title="Персональная цена">
        {{ $new }}
    </div>

    @if ($base && $base != $old && $base != $new)
        <div class="price-type h-0 overflow-hidden text-xxs text-secondary transition-height">Общ. цена</div>
        <div @class(['text-gray-400', 'line-through' => $through])
             title="Общая цена">
            {{ $base }}
        </div>
    @endif

    @if ($original)
        <div class="price-type h-0 overflow-hidden text-xxs text-secondary transition-height">До уцен.</div>
        <div @class(['text-gray-400', 'line-through' => $through])
             title="Цена до уценки">
            {{ $original }}
        </div>
    @endif

    @if ($old)
        <div class="price-type h-0 overflow-hidden text-xxs text-secondary transition-height">Без скидки</div>
        <div @class(['text-gray-400', 'line-through' => $through])
             title="Цена без скидки">
            {{ $old }}
        </div>
    @endif
@endif
