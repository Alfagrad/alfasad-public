@extends('layouts.wide')

@section('content')
    <div class="page grid-area-e">

        <div class="container">

            <div class="make-price-page">

                <div class="brad-crumbs">
                    <a href="{{ route('home.index') }}">Главная</a>
                    »
                    <span>Скачать прайс</span>
                </div>

                <h1>Скачать прайс</h1>

                <div class="grid gap-4 md:grid-cols-2 md:space-y-0">

                    <div class="space-y-4">
                        <x-profile.price-segment class="h-min" />
                        <x-profile.price-settings />
                    </div>

                    <div class="">
                        <h2>Выберите категории для выгрузки:</h2>

                        <div class="make-price-page_category-choice-block js-all-category-block">

                            <label class="category-line all">

                                <div class="input js-all-category">
                                    <input type="checkbox"
                                           name="all"
                                           checked>
                                </div>

                                <div class="name">
                                    Все
                                </div>

                            </label>

                            <form method="post"
                                  action="{{ route('price.download') }}"
                                  target="_blanc">

                                {{ csrf_field() }}

                                @foreach ($categories as $category)
                                    <div class="js-category-block">

                                        <x-price.block :$category
                                                       divClass="js-category"
                                                       inputClass="">
                                            <div class="arrow js-arrow"
                                                 title="Развернуть">
                                                @include('svg.phones_arrow_ico')
                                            </div>
                                        </x-price.block>

                                        @if ($category->childs_available->count())
                                            @foreach ($category->childs_available as $sub_cat)
                                                <div class="sub-category-block js-sub-category-block">

                                                    <x-price.block :category="$sub_cat"
                                                                   class="sub-category"
                                                                   divClass="js-sub-category"
                                                                   inputClass="js-for-category" />

                                                    @if ($sub_cat->childs_available->count())
                                                        @foreach ($sub_cat->childs_available as $sub_sub_cat)
                                                            <div class="js-sub-sub-category-block">

                                                                <x-price.block :category="$sub_sub_cat"
                                                                               class="sub-sub-category"
                                                                               divClass="js-sub-sub-category"
                                                                               inputClass="js-for-category js-for-sub-category" />

                                                                @if ($sub_sub_cat->childs_available->count())
                                                                    @foreach ($sub_sub_cat->childs_available as $sub_sub_sub_cat)
                                                                        <x-price.block :category="$sub_sub_sub_cat"
                                                                                       class="sub-sub-sub-category"
                                                                                       divClass="js-sub-sub-sub-category"
                                                                                       inputClass="js-for-category js-for-sub-category js-for-sub-sub-category" />
                                                                    @endforeach
                                                                @endif

                                                            </div>
                                                        @endforeach
                                                    @endif

                                                </div>
                                            @endforeach
                                        @endif

                                    </div>
                                @endforeach

                                <div class="button-line">
                                    <button type="submit"
                                            name="price_excel">
                                        Скачать Excel
                                    </button>

                                    <button type="submit"
                                            name="price_yml">
                                        Скачать YML
                                    </button>
                                </div>

                                <div class="button-line">
                                    <button type="submit" name="price_brief">
                                        Прайс-лист для ознакомления
                                    </button>
                                </div>
                            </form>

                        </div>
                    </div>

                </div>

            </div>

        </div>

    </div>
@endsection

@section('scripts')
    @parent

    @vite(['resources/js/price_category.js'])

    {{-- <script type="text/javascript" src="{{ asset('assets/js/price_category.js').'?v='.config('constants.version')  }}"> </script> --}}
@endsection
