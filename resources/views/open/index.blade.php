@extends('layouts.open')

@section('content')
    <main>
        <div class="open_main-page_banner-block">
            <div class="open_main-page_banner-block-slider swiper">
                <div class="swiper-wrapper">
                    <div class="open_main-page_banner-block_img swiper-slide">
                        <h3 class="open_main-page_banner-block_text">САДОВАЯ И СТРОИТЕЛЬНАЯ ТЕХНИКА ОПТОМ ДЛЯ ДИЛЕРОВ</h3>
                        <h4 class="open_main-page_banner-block_text-content">НАЛИЧИЕ НА СКЛАДЕ, РЕГУЛЯРНАЯ ДОСТАВКА И СЕРВИСНАЯ ПОДДЕРЖКА ПО ВСЕЙ СТРАНЕ</h4>
                        <a href="{{ route('register.index') }}" class="open_main-page_banner-block_button">ПОЛУЧИТЬ УСЛОВИЯ ДЛЯ ДИЛЕРА</a>
                    </div>
                    <div class="open_main-page_banner-block_img swiper-slide">
                        <h3 class="open_main-page_banner-block_text">ПОКУПАЙТЕ ТЕХНИКУ ОПТОМ НА ВЫГОДНЫХ УСЛОВИЯХ</h3>
                        <h4 class="open_main-page_banner-block_text-content">НАЛИЧИЕ НА СКЛАДЕ, РЕГУЛЯРНАЯ ДОСТАВКА И СЕРВИСНАЯ ПОДДЕРЖКА ПО ВСЕЙ СТРАНЕ</h4>
                        <a href="{{ route('register.index') }}" class="open_main-page_banner-block_button">ЗАРЕГИСТРИРОВАТЬСЯ  <span>→</span></a>
                    </div>
                </div>
            </div>
            <div class="swiper-pagination"></div>
        </div>
    
        <div class="open_main-page_block-wrapper">
            <div class="open_main-page_title">
                <span>НАМ ДОВЕРЯЮТ:</span>
            </div>
    
            <div class="open_main-page_slider swiper">
                <div class="open_main-page_slider-wrapper swiper-wrapper">
                    <div class="open_main-page_slider-slide swiper-slide">
                        <img src="{{ asset('/assets/new/img/main-page-slider/21 1.png') }}" alt="21 vek">
    
                        <img src="{{ asset('/assets/new/img/main-page-slider/oma.png') }}" alt="oma">
                    </div>
                    <div class="open_main-page_slider-slide swiper-slide">
                        <img src="{{ asset('/assets/new/img/main-page-slider/mile.png') }}" alt="mile">
    
                        <img src="{{ asset('/assets/new/img/main-page-slider/all-instruments.png') }}" alt="all instruments">
                    </div>
                    <div class="open_main-page_slider-slide swiper-slide">
                        <img src="{{ asset('/assets/new/img/main-page-slider/traffic-light.png') }}" alt="traffic light">
    
                        <img src="{{ asset('/assets/new/img/main-page-slider/5element.png') }}" alt="5 element">
                    </div>
                    <div class="open_main-page_slider-slide swiper-slide">
                        <img src="{{ asset('/assets/new/img/main-page-slider/21 1.png') }}" alt="21 vek">
    
                        <img src="{{ asset('/assets/new/img/main-page-slider/oma.png') }}" alt="oma">
                    </div>
                    <div class="open_main-page_slider-slide swiper-slide">
                        <img src="{{ asset('/assets/new/img/main-page-slider/mile.png') }}" alt="mile">
    
                        <img src="{{ asset('/assets/new/img/main-page-slider/all-instruments.png') }}" alt="all instruments">
                    </div>
                    <div class="open_main-page_slider-slide swiper-slide">
                        <img src="{{ asset('/assets/new/img/main-page-slider/traffic-light.png') }}" alt="traffic light">
    
                        <img src="{{ asset('/assets/new/img/main-page-slider/5element.png') }}" alt="5 element">
                    </div>
                </div>
            </div>
        </div>
    
        <div class="open_main-page_title pt-8">
            <span>НАШИ ПРЕИМУЩЕСТВА:</span>
        </div>
    
        <div class="open_main-page-advantages">
            <div class="open_main-page-advantage">
                <div class="open_main-page-advantage-value">>20</div>
                <span class="open_main-page-advantage-text">ЛЕТ НА РЫНКЕ БЕЛАРУСИ</span>
            </div>
            <div class="open_main-page-advantage">
                <div class="open_main-page-advantage-value">>1500</div>
                <span class="open_main-page-advantage-text">ДИЛЕРОВ ПО ВСЕЙ БЕЛАРУСИ</span>
            </div>
            <div class="open_main-page-advantage">
                <div class="open_main-page-advantage-value">>115</div>
                <span class="open_main-page-advantage-text">ПОСТАВЩИКОВ ИЗ КИТАЯ РОССИИ И ЕВРОПЫ</span>
            </div>
            <div class="open_main-page-advantage">
                <div class="open_main-page-advantage-value">>20000</div>
                <span class="open_main-page-advantage-text">ПРОЕКТНЫЙ АССОРТИМЕНТ</span>
            </div>
            <div class="open_main-page-advantage">
                <div class="open_main-page-advantage-value">>100</div>
                <span class="open_main-page-advantage-text">СОТРУДНИКОВ</span>
            </div>
            <div class="open_main-page-advantage">
                <div class="open_main-page-advantage-value">>10000 м²</div>
                <span class="open_main-page-advantage-text">МЕТРОВ ОФИСНО-СКЛАДСКОЙ КОМПЛЕКС</span>
            </div>
        </div>
    
        <div class="open_main-page_block-wrapper">
            <div class="open_main-page_title">
                <span>КАТЕГОРИИ ТОВАРОВ:</span>
            </div>

            <div class="open_main-page-categories-slider">
                <div class="open_main-page-categories swiper-wrapper">
                    <div class="open_main-page-category swiper-slide">
                        <a href="{{ route('catalogue.index', 7024) }}">
                            <img src="{{ asset('/assets/new/icons/category-1.png') }}" alt="category 1">
                        </a>
                    </div>
                    <div class="open_main-page-category swiper-slide">
                        <a href="{{ route('catalogue.index', 4667) }}">
                            <img src="{{ asset('/assets/new/icons/category-2.png') }}" alt="category 2">
                        </a>
                    </div>
                    <div class="open_main-page-category swiper-slide">
                        <a href="{{ route('catalogue.index', 4585) }}">
                            <img src="{{ asset('/assets/new/icons/category-3.png') }}" alt="category 3">
                        </a>
                    </div>
                    <div class="open_main-page-category swiper-slide">
                        <a href="{{ route('catalogue.index', 2202) }}">
                            <img src="{{ asset('/assets/new/icons/category-4.png') }}" alt="category 4">
                        </a>
                    </div>
                    <div class="open_main-page-category swiper-slide">
                        <a href="{{ route('catalogue.index', 6032) }}">
                            <img src="{{ asset('/assets/new/icons/category-5.png') }}" alt="category 5">
                        </a>
                    </div>
                    <div class="open_main-page-category swiper-slide">
                        <a href="{{ route('catalogue.index', 28491) }}">
                            <img src="{{ asset('/assets/new/icons/category-6.png') }}" alt="category 6">
                        </a>
                    </div>
                    <div class="open_main-page-category swiper-slide">
                        <a href="{{ route('catalogue.index', 31191) }}">
                            <img src="{{ asset('/assets/new/icons/category-7.png') }}" alt="category 7">
                        </a>
                    </div>
                    <div class="open_main-page-category swiper-slide">
                        <a href="{{ route('catalogue.index', 34782) }}">
                            <img src="{{ asset('/assets/new/icons/category-8.png') }}" alt="category 8">
                        </a>
                    </div>
                    <div class="open_main-page-category swiper-slide">
                        <a href="{{ route('catalogue.index', 27553) }}">
                            <img src="{{ asset('/assets/new/icons/category-9.png') }}" alt="category 9">
                        </a>
                    </div>
                    <div class="open_main-page-category swiper-slide">
                        <a href="{{ route('catalogue.index', 1619) }}">
                            <img src="{{ asset('/assets/new/icons/category-10.png') }}" alt="category 10">
                        </a>
                    </div>             
                </div>
            </div>

            <div class="categories-slider swiper-button-prev triangle-left"></div>
            <div class="categories-slider swiper-button-next triangle-right"></div>
        </div>
    
        <div class="open_main-page-best-selling">
            <div class="open_main-page-best-selling-text">
                <p>ПОЛУЧИ СПИСОК САМЫХ ПРОДАВАЕМЫХ ТОВАРОВ НА 2026 ГОД</p>
                <button id="get-best-selling-btn">ПОЛУЧИТЬ   <span>→</span></button>
            </div>
            <div class="open_main-page-best-selling-img">
                <img src="{{ asset('/assets/new/img/main-page-list-block.jpg') }}" alt="dest selling">
            </div>
        </div>
    
        <div class="open_main-page_block-wrapper no-border">
            <div class="open_main-page-for-dealers">
                <div class="open_main-page-for-dealers-text">
                    КАК ПОКУПАТЬ ПО ОПТОВЫМ ЦЕНАМ?
                </div>
                <div class="open_main-page-for-dealers-conditions">
                    <div class="open_main-page-for-dealers-conditions-condition">
                        <h5 class="open_main-page-for-dealers-conditions-condition-number">01</h5>
                        <div class="open_main-page-for-dealers-conditions-condition-text">
                            <h6>ЗАПОЛНИ ФОРМУ</h6>
                            <span>Укажи свои данные, рег. номер, унп</span>
                        </div>
                    </div>
                    <div class="open_main-page-for-dealers-conditions-condition">
                        <h5 class="open_main-page-for-dealers-conditions-condition-number">02</h5>
                        <div class="open_main-page-for-dealers-conditions-condition-text">
                            <h6>ПОЛУЧИ ОБРАТНУЮ СВЯЗЬ</h6>
                            <span>Сотрудник свяжется с вами, чтобы обсудить условия сотрудничества и зароегистрировать вас в системе</span>
                        </div>
                    </div>
                    <div class="open_main-page-for-dealers-conditions-condition">
                        <h5 class="open_main-page-for-dealers-conditions-condition-number">03</h5>
                        <div class="open_main-page-for-dealers-conditions-condition-text">
                            <h6>ПОКУПАЙ ВЫГОДНО</h6>
                            <span>Покупай запчасти и технику на выгодных условиях</span>
                        </div>
                    </div>
                </div>
            </div>
    
            <div class="open_main-page_title">
                <span>ЛИНЕЙКА НАШИХ БРЕНДОВ</span>
            </div>
    
            <div class="open_main-page_brands-wrapper">
                <div class="open_main-page_brands swiper">
                    <div class="open_main-page_block-brands swiper-wrapper">
                        <div class="swiper-slide">
                            <a class="open_main-page_block-brand" href="http://katana.by/" target="_blank">
                                <img src="{{ asset('/assets/new/logos/katana.png') }}" alt="katana">
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <a class="open_main-page_block-brand" href="http://skiper.by/" target="_blank">
                                <img src="{{ asset('/assets/new/logos/skiper.png') }}" alt="skiper">
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <a class="open_main-page_block-brand" href="http://brado.by/" target="_blank">
                                <img src="{{ asset('/assets/new/logos/brado.jpg') }}" alt="brado">
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <a class="open_main-page_block-brand" href="javascript:void(0);">
                                <img src="{{ asset('/assets/new/logos/welt-main.jpg') }}" alt="brado">
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <a class="open_main-page_block-brand" href="javascript:void(0);">
                                <img src="{{ asset('/assets/new/logos/sbk-main.png') }}" alt="brado">
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <a class="open_main-page_block-brand" href="https://spec-e.by/" target="_blank">
                                <img src="{{ asset('/assets/new/logos/spec-main.jpg') }}" alt="brado">
                            </a>
                        </div>
                        <div class="swiper-slide">
                            <a class="open_main-page_block-brand" href="javascript:void(0);">
                                <img src="{{ asset('/assets/new/logos/altron-main.jpg') }}" alt="brado">
                            </a>
                        </div>
                    </div>
    
                </div>
                <div class="brands-slider swiper-button-prev triangle-left"></div>
                <div class="brands-slider swiper-button-next triangle-right"></div>
            </div>

        </div>
    
        <div class="open_main-page_block-become-dealer">
            <div class="open_main-page_title">
                <h4 class="open_main-page_title-text">Стань нашим дилером</h4>
                <a href="{{ route('for-dealers.create') }}" 
                    target="_blank" 
                    class="open_main-page_block-become-dealer-button">СТАТЬ ДИЛЕРОМ <span>→</span></a>
            </div>
        </div>
    </main>
    @include('includes.popups.get-best-selling')
@endsection

@vite(['resources/js/main_page_swiper_slider.js'])

@section('scripts')
    @parent
@endsection
