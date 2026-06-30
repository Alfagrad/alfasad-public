@extends('layouts.open')
@section('title')
    <title>Стать оптовым партнером Альфасад</title>
    <meta name="description" content="Купить оптом садово-строительную технику в Беларуси и России">
@endsection
@php
    $sentAt = session()->get('dealer_offer_sent_at');
    $message = session()->get('dealer_offer_message');
    $canShow = $sentAt && now()->diffInMinutes($sentAt) < 10;
    $messageError = session()->get('dealer_offer_message_error');
@endphp
@section('content')
    <main>
        <div class="open__dealer-header">
            <div class="open__dealer-header-wrapper">
                <div class="open__dealer-header-text">
                    <p class="open__dealer-header-title">ЗАРАБАТЫВАЙТЕ НА ПРОДАЖЕ СТРОИТЕЛЬНОЙ ТЕХНИКИ С НАДЕЖНЫМ ИМПОРТЕРОМ</p>
                    <div class="open__dealer-header-description">
                        <img src="{{ asset('assets/new/icons/icon-delivery_dealer.png') }}" alt="delivery">
                        <p>ПРЯМЫЕ ПОСТАВКИ БРЕНДОВ SKIPER, BRADO, KATANA, SBK. СОБСТВЕННЫЙ СЕРВИСНЫЙ ЦЕНТР И ДОСТАВКА ПО ВСЕЙ БЕЛАРУСИ ЗА 24 ЧАСА</p>
                    </div>
                </div>
                <div class="open__dealer-header-form">
                    <div class="open__dealer-header-form-wrapper">
                        @if ($canShow && $message)
                            <div class="open__dealer-header-form-success">
                                {{ $message }}
                            </div>
                        @endif
                        @if ($messageError)
                            <div class="open__dealer-header-form-error">
                                {{ $messageError }}
                            </div>
                        @endif
                        <h3 class="open__dealer-header-form-title">ПОЛУЧИТЬ УНИКАЛЬНОЕ ПРЕДЛОЖЕНИЕ</h3>
                        <form action="{{ route('for-dealers.get-unique-offer') }}"
                            class="get-best-selling__form"
                            method="post"
                            id="get-best-selling-form">
                            {{ csrf_field() }}
                            <div class="text-sm mt-2" novalidate>
                                <input 
                                    type="text" 
                                    name="name" 
                                    placeholder="ИМЯ" 
                                    class="text-base w-full focus:brightness-90 focus:outline-none" 
                                    required 
                                    style="transition: border-color 0.3s ease-in-out;">
                                <input 
                                    type="email" 
                                    name="email" 
                                    placeholder="ЭЛЕКТРОННАЯ ПОЧТА" 
                                    class="text-base w-full focus:brightness-90 focus:outline-none" 
                                    required 
                                    style="transition: border-color 0.3s ease-in-out;">

                                <button 
                                    type="submit" 
                                    class="open__dealer-header-form-button"
                                    @if($canShow) disabled @endif>ПОЛУЧИТЬ <span>→</span></button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="open__dealer-info">
            <div class="open__dealer-info-wrapper">
                <div class="open__dealer-info-row">
                    <div class="open__dealer-info-row-icon-wrapper">
                        <img class="open__dealer-info-row-icon" src="{{ asset('assets/new/icons/handshake.png') }}" alt="handshake">
                        <h4 class="open__dealer-info-row-title">МЫ НЕ КОНКУРЕНТЫ СВОИМ КЛИЕНТАМ</h4>
                    </div>
                    <h4 class="open__dealer-info-row-title">МЫ ЗАРАБАТЫВАЕМ, КОГДА ЗАРАБАТЫВАЕТЕ ВЫ!</h4>
                    <p class="open__dealer-info-row-text mobile">Ваш клиент - это только ваш клиент. Мы принципиально не развиваем собственную розницу и не демпингуем на маркетплейсах.</p>
                    <p class="open__dealer-info-row-text mobile">Наша задача - помочь вам продавать больше</p>
                    <a href="{{ route('for-dealers.create') }}" 
                        target="_blank" 
                        class="open_main-page_block-become-dealer-button">СТАТЬ ПАРТНЕРОМ <span>→</span>
                    </a>
                </div>
                <div class="open__dealer-info-row">
                    <img class="open__dealer-info-row-icon" src="{{ asset('assets/new/icons/checkin-dealer-info.jpg') }}" alt="checkin">
                    <h4 class="open__dealer-info-row-title">МЫ НЕ КОНКУРЕНТЫ СВОИМ КЛИЕНТАМ</h4>
                    <h4 class="open__dealer-info-row-title tablete">МЫ ЗАРАБАТЫВАЕМ, КОГДА ЗАРАБАТЫВАЕТЕ ВЫ!</h4>
                    <p class="open__dealer-info-row-text">Ваш клиент - это только ваш клиент. Мы принципиально не развиваем собственную розницу и не демпингуем на маркетплейсах.</p>
                    <p class="open__dealer-info-row-text">Наша задача - помочь вам продавать больше</p>
                    <a href="{{ route('for-dealers.create') }}" 
                        target="_blank" 
                        class="open_main-page_block-become-dealer-button">СТАТЬ ПАРТНЕРОМ <span>→</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="open__dealer-ecosystem">
            <h3 class="open__dealer-ecosystem-title">ЭКОСИСТЕМА РАБОТЫ</h3>
            <div class="open__dealer-ecosystem-items">
                <div class="open__dealer-ecosystem-item">
                    <img class="open__dealer-ecosystem-item-img" src="{{ asset('assets/new/icons/eco-WMS.png') }}" alt="wms">
                    <h5 class="open__dealer-ecosystem-item-title">СКЛАД WMS:</h5>
                    <p class="open__dealer-ecosystem-item-text">Исключаем пересорт и ошибки. Точность сборки заказов — 99,9%.</p>
                </div>
                <div class="open__dealer-ecosystem-item">
                    <img class="open__dealer-ecosystem-item-img" src="{{ asset('assets/new/icons/eco-24.png') }}" alt="24/7">
                    <h5 class="open__dealer-ecosystem-item-title">ЛОГИСТИКА 24/7</h5>
                    <p class="open__dealer-ecosystem-item-text">Собственный автопарк. Доставка в любой областной и районный центр минимум раз в неделю (Минск — день в день)</p>
                </div>
                <div class="open__dealer-ecosystem-item">
                    <img class="open__dealer-ecosystem-item-img" src="{{ asset('assets/new/icons/eco-settings.png') }}" alt="settings">
                    <h5 class="open__dealer-ecosystem-item-title">СЕРВИС</h5>
                    <p class="open__dealer-ecosystem-item-text">Свой сервисный центр. Быстрый гарантийный ремонт, наличие запчастей. Забираем брак прямо с вашей точки</p>
                </div>
                <div class="open__dealer-ecosystem-item">
                    <img class="open__dealer-ecosystem-item-img" src="{{ asset('assets/new/icons/eco-persent.png') }}" alt="persent">
                    <h5 class="open__dealer-ecosystem-item-title">ФИНАНСЫ</h5>
                    <p class="open__dealer-ecosystem-item-text">Гибкая система скидок, отсрочка платежа и контроль МРЦ (минимальных розничных цен) для защиты вашей маржи</p>
                </div>
                <div class="open__dealer-ecosystem-item">
                    <img class="open__dealer-ecosystem-item-img" src="{{ asset('assets/new/icons/eco-last.png') }}" alt="assortment">
                    <h5 class="open__dealer-ecosystem-item-title">АССОРТИМЕНТ</h5>
                    <p class="open__dealer-ecosystem-item-text">100% гарантия наличия заявленного товара. Хиты продаж всегда на полках</p>
                </div>
            </div>
        </div>

        <div class="open__dealer-brands">
            <div class="open__dealer-brands-items">
                <a href="https://skiper.by/" target="_blank">
                    <img src="{{ asset('assets/new/logos/dealer-skiper.png') }}" alt="skiper">
                </a>
                <a href="https://brado.by/" target="_blank">
                    <img src="{{ asset('assets/new/logos/dealer-brado.png') }}" alt="brado">
                </a>
                <a href="https://katana.by/" target="_blank">
                    <img src="{{ asset('assets/new/logos/dealer-katana.png') }}" alt="katana">
                </a>
                <img src="{{ asset('assets/new/logos/dealer-altron.png') }}" alt="altron">
                <img src="{{ asset('assets/new/logos/dealer-welt.png') }}" alt="welt">
                <img src="{{ asset('assets/new/logos/dealer-sbk.png') }}" alt="sbk">
                <a href="https://spec-e.by/" target="_blank">
                    <img src="{{ asset('assets/new/logos/dealer-spec.png') }}" alt="spec">
                </a>
            </div>
            <div class="open__dealer-brands-img">
                <div class="open__dealer-brands-img-wrapper">
                    <h4 class="open__dealer-brands-img-title">Бренды, которые знают и ищут покупатели</h4>
                    <p class="open__dealer-brands-img-text">Широкий ассортимент в разных ценовых сегментах: от бытового до профессионального</p>
                </div>
            </div>
        </div>

        <div class="open__dealer-service">
            <div class="open__dealer-service-wrapper">
                <div class="open__dealer-service-img">
                    <h4 class="open__dealer-service-img-title">УПРАВЛЯЙТЕ ЗАКУПКАМИ ОНЛАЙН</h4>
                    <img class="open__dealer-service-img-picture" src="{{ asset('assets/new/img/dealer-feature.png') }}" alt="service">
                    <img class="open__dealer-service-img-picture-mobile" src="{{ asset('assets/new/img/iInner-screen-dealer-page.png') }}" alt="service">
                    <a href="{{ route('register.index') }}" 
                        target="_blank" 
                        class="open__dealer-service-img-button">ЗАРЕГИСТРИРОВАТЬСЯ 
                    </a>
                </div>
                <div class="open__dealer-service-features">
                    <div class="open__dealer-service-feature">
                        <img src="{{ asset('assets/new/icons/checkin.png') }}" alt="check in">
                        <p class="open__dealer-service-feature-text">100% гарантия наличия заявленного товара. Хиты продаж всегда на полках</p>
                    </div>
                    <div class="open__dealer-service-feature">
                        <img src="{{ asset('assets/new/icons/checkin.png') }}" alt="check in">
                        <p class="open__dealer-service-feature-text">Оформление заказа за 2 минуты</p>
                    </div>
                    <div class="open__dealer-service-feature">
                        <img src="{{ asset('assets/new/icons/checkin.png') }}" alt="check in">
                        <p class="open__dealer-service-feature-text">Отслеживание статуса ремонта техники</p>
                    </div>
                    <div class="open__dealer-service-feature">
                        <img src="{{ asset('assets/new/icons/checkin.png') }}" alt="check in">
                        <p class="open__dealer-service-feature-text">Скачивание счетов и накладных</p>
                    </div>
                    <div class="open__dealer-service-feature">
                        <img src="{{ asset('assets/new/icons/checkin.png') }}" alt="check in">
                        <p class="open__dealer-service-feature-text">Настройка ценников для вашего магазина</p>
                    </div>
                    <a href="{{ route('register.index') }}" 
                        target="_blank" 
                        class="open__dealer-service-img-button open__dealer-service-img-button-mobile">ЗАРЕГИСТРИРОВАТЬСЯ 
                    </a>
                </div>
            </div>
        </div>

        <div class="open__dealer-facts">
            <h3 class="open__dealer-facts-title">ЦИФРЫ И ФАКТЫ</h3>
            <div class="open__dealer-facts-items">
                <div class="open__dealer-facts-item">
                    <div class="open__dealer-facts-item-row">
                        <div class="open__dealer-facts-item-number">>20</div>
                    </div>
                    <p class="open__dealer-facts-item-text">ЛЕТ НА РЫНКЕ БЕЛАРУСИ</p>
                </div>
                <div class="open__dealer-facts-item">
                    <div class="open__dealer-facts-item-row">
                        <div class="open__dealer-facts-item-number">87%</div>
                    </div>
                    <p class="open__dealer-facts-item-text">ИНДЕКС ЛОЯЛЬНОСТИ ПАРТНЕРОВ (NPS)</p>
                </div>
                <div class="open__dealer-facts-item">
                    <div class="open__dealer-facts-item-row">
                        <div class="open__dealer-facts-item-number">1 час</div>
                    </div>
                    <p class="open__dealer-facts-item-text">МАКСИМАЛЬНОЕ ВРЕМЯ ОБРАБОТКИ ЗАЯВКИ</p>
                </div>
                <div class="open__dealer-facts-item">
                    <div class="open__dealer-facts-item-row">
                        <div class="open__dealer-facts-item-number">1000+</div>
                    </div>
                    <p class="open__dealer-facts-item-text">ПАРТНЕРОВ ПО ВСЕЙ СТРАНЕ</p>
                </div>
            </div>
        </div>

        <div class="open__dealer-conditions">
            <div class="open__dealer-conditions-wrapper">
                <div class="open__dealer-conditions-text">
                    <h3 class="open__dealer-conditions-text-title">ГОТОВЫ ОБСУДИТЬ УСЛОВИЯ?</h3>
                    <p class="open__dealer-conditions-text-description">Оставьте контакты, и персональный менеджер свяжется с вами, чтобы предложить индивидуальные условия сотрудничества</p>
                </div>
                <div class="open__dealer-conditions-form">
                    @if ($canShow && $message)
                        <div class="open__dealer-conditions-form-success">
                            {{ $message }}
                        </div>
                    @endif
                    <h3 class="open__dealer-conditions-form-title">ПОЛУЧИТЬ УНИКАЛЬНОЕ ПРЕДЛОЖЕНИЕ</h3>
                    <form action="{{ route('for-dealers.get-unique-offer') }}"
                        class="get-best-selling__form"
                        method="post"
                        id="get-best-selling-form">
                        {{ csrf_field() }}
                        <div class="text-sm mt-2 open__dealer-conditions-form-inputs" novalidate>
                            <input
                                type="text"
                                name="name"
                                placeholder="ФИО"
                                class="text-base w-full focus:brightness-90 focus:outline-none"
                                required
                                style="transition: border-color 0.3s ease-in-out;">
                            <input 
                                type="email" 
                                name="email" 
                                placeholder="ЭЛЕКТРОННАЯ ПОЧТА" 
                                class="text-base w-full focus:brightness-90 focus:outline-none" 
                                required 
                                style="transition: border-color 0.3s ease-in-out;">

                            <button
                                type="submit"
                                class="open__dealer-header-form-button"
                                @if($canShow) disabled @endif>ПОЛУЧИТЬ <span>→</span></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>

@endsection

@section('scripts')
    @parent
@endsection
