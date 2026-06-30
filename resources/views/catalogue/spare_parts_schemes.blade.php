@extends('layouts.app')

@section('content')
    <div class="spare">
        <h2 class="spare__page-title">Страница работает в тестовом режиме.</h2>
        <div class="spare__content">
            <aside class="relative">
                <x-menu.left-catalogue-spares class="spare__aside" 
                    :sparePartsNomenclatureTypes="[]"
                    :sparePartsProductTypes="$sparePartsProductTypes"
                    :sparePartsSchemes="true"
                />
            </aside>
        
            <div class="grid-area-e spare__wrapper">
                <div class="items__header"> 
                   <h3 class="spare__page-title">Схемы запчастей</h3>
                </div>
                <div id="spare-schemes"
                     class="catalog-page_catalog-lines-block h-full">

                    <div class="spare__page-subtitle flex justify-center py-8">
                        Выберите товар в окне слева
                    </div>

                    <div class="hidden spare__spare-schemes">
                        <livewire:item-spares/>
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
@vite(['resources/js/categories-modal.js', 'resources/js/spare_items.js', 'resources/js/blowup.js', 'resources/js/spare-part-schemes.js'])

