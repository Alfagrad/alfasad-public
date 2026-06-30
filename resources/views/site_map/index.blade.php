@extends('layouts.open')
@section('content')
    <div class="container">
        <div class="w-full p-20 bg-stone-lightest">
            <div class="text space-y-8">
                <h2 class="m-0 text-5xl">Карта сайта</h2>
                <p class="text-black text-xl">Используйте эту страницу, чтобы найти то, что вам нужно.</p>
            </div>
        </div>
        <div class="flex-row flex flex-row">
            <div class="site-map-block flex flex-wrap gap-5">
                <div class="flex flex-col bg-white rounded-lg p-5 shadow-md mt-5">
                    <div class="flex items-center">
                        <div class="mr-5">
                            @include('svg.info')
                        </div>
                        <h3 class="text-2xl text-black">О компании</h3>
                    </div>
                    <ul class="mt-2.5 pl-5 text-gray-700 space-y-2">
                        <li><a href="https://alfastok.by/news">Новости</a></li>
                        <li><a href="https://alfastok.by/pages/about_us">Описание</a></li>
                        <li><a href="https://alfastok.by/pages/employees">Наши сотрудники</a></li>
                        <li><a href="https://alfastok.by/pages/delivery">Доставка</a></li>
                        <li><a href="https://alfastok.by/pages/contacts">Контакты</a></li>
                        <li><a href="https://alfastok.by/pages/documents">Документы</a></li>
                    </ul>
                </div>
            </div>

            <div class="site-map-block flex flex-wrap gap-5">
                <div class="flex flex-col bg-white rounded-lg p-5 shadow-md ml-14 mt-5">
                    <div class="flex items-center">
                        <div class="mr-5">
                            @include('svg.service-center')
                        </div>
                        <h3 class="text-2xl text-black">Сервис-центр</h3>
                    </div>
                    <ul class="mt-2.5 pl-5 text-gray-700 space-y-2">
                        <li><a href="https://alfastok.by/pages/addresses">Адреса СЦ</a></li>

                        <li><a href="https://alfastok.by/pages/docs">Ремонты, брак, документы СЦ</a></li>

                        <li><a href="https://alfastok.by/pages/erip">Оплата через ЕРИП</a></li>
                        <li><a href="https://alfastok.by/pages/repair-status">Проверить статус ремонта</a></li>
                    </ul>
                </div>
            </div>

            <div class="site-map-block flex flex-wrap gap-5">
                <div class="flex flex-col bg-white rounded-lg p-5 shadow-md ml-14 mt-5">
                    <div class="flex items-center">
                        <div class="mr-5">
                            @include('svg.marketing')
                        </div>
                        <h3 class="text-2xl text-black">Маркетинг</h3>
                    </div>
                    <ul class="mt-2.5 pl-5 text-gray-700 space-y-2">
                        <li><a href="https://alfastok.by/pages/brands">Бренды</a></li>

                        <li><a href="https://alfastok.by/pages/skachat-reklama">Рекламные материалы</a></li>

                        <li><a href="https://alfastok.by/cookie-documents">Защита персональных данных</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Separator Line -->
        <hr class="border-0 border-t border-gray-300  mx-auto my-10">

        <div class="site-map-block flex flex-wrap gap-5 mt-5">
            @foreach ($cats->where('parent_id_1c', 0)->where('name', '!=', 'Запчасти для инструмента')->where('id_1c', '!=', 1619) as $cat)
<div class="flex-1 min-w-[250px] bg-white shadow-md">
                    <div class="bg-main p-3.5 flex items-center">
                        <div class="mr-5">
                            <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="24" height="24"
                                 viewBox="0 0 256 256">
                                <g fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round"
                                   stroke-linejoin="round" stroke-miterlimit="10" stroke-dasharray=""
                                   stroke-dashoffset="0" font-family="none" font-weight="none" font-size="none"
                                   text-anchor="none" class="mix-blend-normal">
                                    <g transform="scale(10.6667,10.6667)">
                                        <path
                                            d="M7.2998 5H22L20 12H8.37675M21 16H9L7 3H4M4 8H2M5 11H2M6 14H2M10 20C10 20.5523 9.55228 21 9 21C8.44772 21 8 20.5523 8 20C8 19.4477 8.44772 19 9 19C9.55228 19 10 19.4477 10 20ZM21 20C21 20.5523 20.5523 21 20 21C19.4477 21 19 20.5523 19 20C19 19.4477 19.4477 19 20 19C20.5523 19 21 19.4477 21 20Z"></path>
                                    </g>
                                </g>
                            </svg>
                        </div>
                        <a href="{{ asset('catalogue/' . $cat->id_1c) }}" class="no-underline">
                            <h3 class="text-base text-white m-0">{{ $cat->name }}</h3>
                        </a>
                    </div>

                    <div class="flex flex-col mt-2.5 pl-5">
                        @foreach ($cats->where('parent_id_1c', $cat->id_1c) as $sub_cat)
                <a href="{{ asset('catalogue/' . $sub_cat->id_1c) }}" class="ml-[-5px] text-gray-800">
                    <li class="list-none my-1.5">{{ $sub_cat->name }}</li>
                </a>
            @endforeach
        </div>
    </div>
    @endforeach
    </div>
    </div>
@endsection
