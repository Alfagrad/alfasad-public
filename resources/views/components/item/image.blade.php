@props(['header' => false, 'block' => false, 'item' => null])

<div {{ $attributes->class([
    'catalogue-item catalogue-center catalog-item-line_image-wrapper w-full',
    'js-zoom-wrapper' => $item->image->sm,
]) }}
     data-id-1c="{{ $item->id_1c }}">
    @if (!$item->isWork())

        <img src="{{ $item->image->sm }}"
             class="object-cover">

        @if ($item->is_new_item)
            <div class="catalog-item-line_new-item-sign">NEW</div>
        @endif

        @if ($item->image->mid)
            <div class="zoom-pic js-zoom-pic w-max"
                 data-path="{{ $item->image->mid }}"></div>
        @endif

    @endif
</div>
