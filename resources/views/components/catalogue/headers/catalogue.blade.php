@props(['category' => ''])

<div class="center bg-stone-light px-1 py-1">
    <div class="catalog-lines-section_toggler js-catalog-toggler"
         data-cat_index="{{ $cat_index ?? 1 }}"
         title="Скрыть-показать товары категории - {{ is_string($category) ? $category : $category?->name }}">
        -
    </div>
</div>
<div class="ic flex bg-stone-light px-3 py-1 font-bold">{{ is_string($category) ? $category : $category?->name }}
</div>
<div class="center bg-stone-light px-1 py-1 text-center text-xs">Цена BYN с НДС</div>
<div class="center bg-stone-light px-1 py-1 text-center text-xs">Наценка дилера, %</div>
<div class="center bg-stone-light px-1 py-1 text-center text-xs">МРЦ BYN</div>
<div class="center bg-stone-light px-1 py-1"></div>
<div class="center bg-stone-light px-1 py-1"></div>
