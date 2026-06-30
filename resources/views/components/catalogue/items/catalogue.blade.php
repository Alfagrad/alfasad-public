@foreach ($categories ?? [] as $cat)
    @if ($cat->items->count() <= 0)
        @if ($categories->count() == 1)
            <div class="mt-8 text-center text-xl uppercase text-main">
                Товаров нет
            </div>
        @endif
        @continue
    @endif

    @if(request()->route()->getName() == 'catalogue.spare-parts')
        <x-catalogue.spare-items :$singular
                        :$agreement
                        :$autoclosed
                        :category="$cat"
                        :items="$items" />
    @else
        <x-catalogue.items :$singular
                        :$agreement
                        :$autoclosed
                        :category="$cat"
                        :items="$autoclosed ? [] : $cat->items" />
    @endif

    @if (($href ?? false) && $loop->last)
        <div id="load-more-status"
             class="center relative mt-4 flex">
            <a href="{{ $href }}"
               id="load-more"
               class="color-main hover-opacity p-md">Загрузить еще</a>

        </div>
    @endif
@endforeach

