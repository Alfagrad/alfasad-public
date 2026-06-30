@extends('layouts.wide')

@section('content')
<div class="page grid-area-e">
    <div class="flex gap-4">
        <x-menu.catalogue_btn_full />
        <div class="container">
            <div>
                <h2>Категория каталога <strong>{{ $category->name }}</strong></h2>
            </div>
        </div>
    </div>

    <div id="items" class="js-lines-block">
        @foreach ($categories ?? [] as $cat)
            @if ($cat->items->count() <= 0)
                @if ($categories->count() == 1)
                    <div class="mt-8 text-center text-xl uppercase text-main">
                        Товаров нет
                    </div>
                @endif
                @continue
            @endif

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

    </div>
</div>
@endsection

@vite(['resources/js/jquery.cookie.js', 'resources/js/filters_line.js', 'resources/js/picture_zoom.js', 'resources/js/youtube.js'])
@vite(['resources/js/categories.js', 'resources/js/get_products.js'])