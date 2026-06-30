<div {{ $attributes->merge(['class' => 'catalog-lines-section_item-filter-toggler-element']) }}>
    <div class="checkbox">
        <span>
            @include('svg.galochka_ico')
        </span>
    </div>
    <div class="title">{{ $slot }}</div>
</div>
