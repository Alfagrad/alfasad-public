@extends('layouts.thin')

@section('content')
    <div class="grid-area-e">
        @include('includes.filters_line')

        @if (count($categoriesForToggle ?? []) > 1)
            <div id="categories-for-toggle"
                 class="custom-scrollbar opacity-1 flex max-h-24 flex-wrap transition-opacity duration-500">
                @foreach ($categoriesForToggle as $cat)
                    <a href="{{ $route . '/' . $cat->id_1c . '?' . http_build_query(request()->query()) }}"
                       class="lazy-category mr-4 underline p-sm">{{ $cat->name }}</a>
                @endforeach
            </div>
        @endif

        <div id="items"
             class="catalog-page_catalog-lines-block">
            @include('search.page', compact('items', 'category'))
        </div>

    </div>

    <x-notifications.info-banner />

    {{-- Всплывающее окно видео Youtube --}}
    @include('includes.popups.youtube')
    {{-- Всплывающее окно Хочу дешевле --}}
    @include('includes.popups.want_cheaper')
    {{-- Всплывающее окно загрузки --}}
    @include('includes.popups.working')
@endsection

@vite(['resources/js/jquery.cookie.js', 'resources/js/filters_line.js', 'resources/js/catalog_items_toggler.js', 'resources/js/picture_zoom.js', 'resources/js/youtube.js', 'resources/js/item_price_tags_toggle.js'])
@vite(['resources/js/sort.js'])
{{-- @vite(['resources/js/search.js']) --}}
