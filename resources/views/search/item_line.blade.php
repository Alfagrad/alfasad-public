<div class="row dropper">
    <a href="{{ route('item.index', [$item->id_1c]) }}"
       class=""
       title="{{ $item->name }}">

        @php
            $name = preg_replace($patterns, $replace, $item->name);
        @endphp

        {!! $name !!}
    </a>

    <div class="arrow"></div>

</div>

<div class="center inset js-item-element flex-y-2">

    @if ($item->image->mid)
        <a href="{{ route('item.index', [$item->id_1c]) }}"
           class="w-image">
            <img src="{{ $item->image->mid }}">
        </a>
    @endif

    <div class="name">
        <a href="{{ route('item.index', [$item->id_1c]) }}"
           class="">
            {{ $item->name }}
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

    {{--     @if ($item->discounted_rub && $item->is_action)

    <div class="sale-line">
        <div class="sticker _sale">
            {{ $discountString }}
        </div>


        @if ($item->mini_text != '')

        <div class="roll inline-roll _sale" title="{{ $item->mini_text }}">
            %
        </div>

        @endif

    </div>


    @endif --}}

    <x-item.buy_block :$item></x-item.buy_block>

</div>
