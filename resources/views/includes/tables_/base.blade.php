<div class="catalog-lines-section_catalog-name-block-wrapper js-cat-header {{ $archive_cat_class ?? '' }}">

    @php
        $lineView ??= 'catalogue';
    @endphp

    <div class="catalog-lines-section_catalog-name-block">

        @yield($lineView . '_select')

        @yield($lineView . '_category')

        @yield($lineView . '_scheme')

        @yield($lineView . '_name')

        <div class="hidden md:flex">

            @if (profile()->isDealer())
                @yield($lineView . '_opt_prices')

                @yield($lineView . '_calculated_prices')

                <div class="table-middle"></div>

                @yield($lineView . '_total')
            @endif

            <div class="table-middle"></div>

            @yield($lineView . '_delete')

        </div>


    </div>

</div>

<div class="js-lines-block">
    @foreach ($items ?? [] as $item)
        @include('item.line.' . $lineView)
    @endforeach
</div>
