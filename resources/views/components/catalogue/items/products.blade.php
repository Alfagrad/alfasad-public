@foreach ($categories ?? [] as $cat)
    @if ($cat->items->count() > 0)
        <h3 style="color: #ae0d36; font-weight: 700; margin-top: 20px;"><a href="{{ route('catalogue.products',  $cat->id_1c) }}">{{ $cat->name }}</a></h3>
        @foreach ($cat->items ?? [] as $item)
            <div 
                class="spare__item catalogue__item"
                @class([
                    'js-item js-filtred-item js-item-element contents',
                    'js_new_item' => $item->is_new_item,
                    'js-avalible-item' => $item->amount->exists(),
                    'js-soon' => $item->expected_date->isExpected(),
                    'js_action' => $item->discount->suitable()->exists,
                ])
                data-name="{{ $item->name }}">
                <x-item.image 
                    @class([
                        'spare__item-img',
                        'bg-green-50' => request()->routeIs('catalogue.index') &&
                            $item->segment->isLiquidation(),
                    ])
                    :$item 
                />
                <x-item.name :$item></x-item.name>
                <x-catalogue.actions.catalogue :$item />
            </div>
        @endforeach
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