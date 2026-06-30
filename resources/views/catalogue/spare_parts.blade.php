@extends('layouts.app')

@section('content')
    <div class="spare">
        <h2 class="spare__page-title">Страница работает в тестовом режиме.</h2>
        <div class="">
            @include('includes.filters_line')
        </div>
        <div class="spare__content">
            <aside class="relative">
                <x-menu.left-catalogue-spares class="spare__aside" 
                    :sparePartsNomenclatureTypes="$sparePartsNomenclatureTypes"
                    :sparePartsProductTypes="$sparePartsProductTypes"
                />
            </aside>
        
            <div class="grid-area-e spare__wrapper">
                <div class="items__header">
                    <div class="items__header-article">АРТИКУЛ</div>
                    <div class="items__header-name">НАИМЕНОВАНИЕ</div>
                    <div class="items__header-discount">СКИДКА</div>
                    <div class="items__header-mrc">МРЦ  BYN</div>
                    <div class="items__header-price">ЦЕНА</div>
                    <div class="items__header-cart">
                        <img src="{{ asset('/assets/new/icons/catalogue/cart.png') }}" alt="cart">
                    </div>
                    <div class="items__header-cart-bag">
                        <img src="{{ asset('/assets/new/icons/catalogue/cart-bag.png') }}" alt="cart-bag">
                    </div>
                </div>
                <div id="items"
                     class="catalog-page_catalog-lines-block h-full">
        
                    <div data-loading
                         class="hidden h-3/4 w-full">
                        <div class="spinner m-auto mt-1/10 aspect-square w-1/5 border-4"></div>
                    </div>
        
                </div>
            </div>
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

@vite(['resources/js/jquery.cookie.js', 'resources/js/filters_line.js', 'resources/js/picture_zoom.js', 'resources/js/youtube.js'])
@vite(['resources/js/categories.js', 'resources/js/spare_items.js'])

