<x-catalogue.headers.catalogue :$category></x-catalogue.headers.catalogue>

<div class="js-lines-block contents"
     style="{{ request()->path() == 'catalogue/liquidation' ? 'display:none;' : '' }}">

    @foreach ($items ?? [] as $item)
        {{-- @continue(!$item->price->exists()) --}}

        {{-- <div class='catalog-item-line_wrapper js-item-element js-filtred-item js-sort-item {{ $item->is_new_item ? 'js_new_item' : '' }} {{ $item->amount->exists() ? 'js-avalible-item' : '' }} {{ $item->amount->isExpected() ? 'js-soon' : '' }} js-count-{{ $item->amount->sort() }} js-item-{{ $item->id_1c }}' --}}
        <div @class([
            'contents catalog-item-line_wrapper js-item-element js-filtred-item js-sort-item js-count-{{ $item->amount->sort() }} js-item-{{ $item->id_1c }}',
            'js_new_item' => $item->is_new_item,
            'js-avalible-item' => $item->amount->exists(),
            'js-soon' => $item->amount->isExpected(),
            'bg-green-50' =>
                request()->routeIs('catalogue.index') &&
                $item->segment->isLiquidation(),
        ])
             data-name="{{ $item->name }}"
             data-id-1c="{{ $item->id_1c }}"
             data-price="{{ $item->price->opt() }}">

            <div class="_catalog-item-line catalogue-line contents">

                <x-item.image :$item></x-item.image>
                <div class="contents">
                    <x-item.name :$item></x-item.name>
                    <x-catalogue.actions.catalogue :$item />
                </div>
            </div>

        </div>
    @endforeach
</div>
