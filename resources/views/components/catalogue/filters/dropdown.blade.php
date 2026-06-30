<div class="group flex-x-1 ic">
    <div class="catalog-lines-section_item-filter-ico">
        <x-dynamic-component :component="'svg.' . $attributes->get('ico')" />
        {{-- @include('svg.' . $ico) --}}
    </div>
    <div class="hidden lg:block _catalog-lines-section_item-filter-title">
        {{ $slot }}
    </div>
    <div class="hidden sm:block catalog-lines-section_item-filter-arrow">
        <x-svg.phones_arrow_ico class='h-1em group-hover:rotate-180 transition-transform' />
    </div>
</div>
