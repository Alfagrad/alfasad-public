{{-- <div class=""> --}}
{{-- <div class="row dropper">
        <a href="{{ route('item.index', [$item->id_1c]) }}"
           class=""
           title="{{ $item->name }}">

            @highlight($item->name, $keywords ?? [])
        </a>

        <div class="arrow"></div>

    </div> --}}

<div class="center inset js-item-element flex-y-2 p-lg">

    @if ($item->image->mid)
        <a href="{{ route('item.index', $item->id_1c) }}"
           class="w-image">
            <img src="{{ $item->image->mid }}"
                 class='w-[200px]'>
        </a>
    @endif

    <div class="name">
        <a href="{{ route('item.index', $item->id_1c) }}"
           class="">
            @highlight($item->name, $keywords ?? [])
        </a>

        @if (trim($item->discount_str) && $discount_str)
            <br>
            <span class="js-action-string"
                  style="color: red; display: {{ $action_string_style }}">
                {{ $discount_str }}
            </span>
        @endif

    </div>

    <div class="sale-line">

        @if ($item->discount_str)
            <div class="action-sing">АКЦИЯ</div>
        @elseif ($item->spec_price == 1)
            <div class="action-sing spec">Спецпредложение</div>
        @endif

    </div>

    <x-item.buy_block :$item></x-item.buy_block>

</div>
{{-- </div> --}}
