@extends('layouts.thin')

@section('content')
    <div class="grid-area-e">
        @include('includes.filters_line')
        <x-breadcrumbs :category="$category"></x-breadcrumbs>

        @if (count($categoriesForToggle ?? []) > 1)
            <div x-data="{show:false}" id="categories-for-toggle" class="opacity-1 transition-opacity duration-500">
                <div class="columns-1 sm:columns-2 lg:columns-3 gap-4">
                    @foreach ($categoriesForToggle->take(11) as $cat)
                        <a href="{{ $route . '/' . $cat->id_1c . '?' . http_build_query(request()->query()) }}"
                           class="lazy-category underline p-sm block break-inside-avoid">{{ $cat->name }}</a>
                    @endforeach
                    @if(count($categoriesForToggle) > 11)
                        <button x-show="!show" @click="show = true" class="toggle-categories-btn">
                            <span>Показать все категории ▼</span>
                        </button>
                        <div x-show="show">
                            @foreach ($categoriesForToggle->skip(11) as $cat)
                                <a href="{{ $route . '/' . $cat->id_1c . '?' . http_build_query(request()->query()) }}"
                                   class="lazy-category underline p-sm block break-inside-avoid">{{ $cat->name }}</a>
                            @endforeach
                        </div>
                        <button x-show="show" @click="show = false" class="toggle-categories-btn">
                            <span>Скрыть категории ▲</span>
                        </button>
                    @endif
                </div>
            </div>
        @endif

        <div id="items" class="catalog-page_catalog-lines-block">
            @if(count($categories) > 0)
                <x-catalogue.items.catalogue
                    :categories="$categories"
                    :singular="$singular"
                    :agreement="$agreement"
                    :autoclosed="$autoclosed"
                    :items="$items ?? []"
                    :href="$href ?? null"/>
            @endif
        </div>
    </div>

    <x-notifications.info-banner/>

    {{-- Всплывающее окно видео Youtube --}}
    @include('includes.popups.youtube')
    {{-- Всплывающее окно Хочу дешевле --}}
    @include('includes.popups.want_cheaper')
    {{-- Всплывающее окно загрузки --}}
    @include('includes.popups.working')
@endsection

@vite(['resources/js/jquery.cookie.js', 'resources/js/filters_line.js', 'resources/js/catalog_items_toggler.js', 'resources/js/picture_zoom.js', 'resources/js/youtube.js', 'resources/js/item_price_tags_toggle.js'])
@vite(['resources/js/categories.js', 'resources/js/get_products.js'])
