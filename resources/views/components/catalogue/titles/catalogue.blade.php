@props(['category'])
@php
    $lastCategory = [
        'discount',
        'new',
        'receipts',
    ];

    $collapesedCategoriesPath = [
        'catalogue/discount',
        'catalogue/new',
        'catalogue/receipts',
    ];

    $isCollapesedCategory = function() use ($collapesedCategoriesPath, $lastCategory): bool
    {
        if (in_array(request()->path(), $collapesedCategoriesPath)) {
            return true;
        } else if (in_array(session()->get('last_category'), $lastCategory) && request()->path() != 'search/page') {
            return true;
        }

        return false;
    };
@endphp
{{-- Свернуть --}}
<div class="center catalogue-header">
    <div @class(['catalog-lines-section_toggler js-catalog-toggler', 'toggled' => $isCollapesedCategory()])
         {{-- 'toggled' => request()->path() == 'catalogue/liquidation', --}}
         data-cat_index="{{ $cat_index ?? 1 }}"
         title="Скрыть-показать товары категории - {{ is_string($category) ? $category : $category?->name }}">
         @if ($isCollapesedCategory())
             +
         @else
             -
         @endif
    </div>
</div>

{{-- Название  --}}
<div class="ic catalogue-header col-span-4 flex font-bold catalogue:col-span-1">
    {{ is_string($category) ? $category : $category?->name }}
</div>

@if (user()->isCan('createItem', profile()->cart->main()))
    {{-- ОПТ --}}
    <div class="center catalogue-header hidden text-center text-xs catalogue:flex">
        Цена BYN с НДС
    </div>

    {{-- Скидка --}}
    <div class="center catalogue-header hidden text-center text-xs catalogue:flex">
        Скидка
    </div>
@endif

{{-- МРЦ --}}
<div class="center catalogue-header hidden text-center text-xs catalogue:flex">МРЦ BYN</div>

{{-- Корзина и остаток --}}
@if (user()->isCan('createItem', profile()->cart->main()))
    <div class="center catalogue-header hidden catalogue:flex"></div>
    <div class="center catalogue-header hidden catalogue:flex"></div>
@endif
