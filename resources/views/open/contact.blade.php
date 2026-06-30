@extends('layouts.open')

@section('content')
    <div class="open__contact-page">
        <div class="open__contact-page-header">
            <h2>КОНТАКТЫ</h2>
        </div>

        <div class="open__contact-page-title-block container mobile">
            <img src="{{ asset('/assets/new/icons/contacts-car.jpg') }}" alt="icon car">
            <h3 class="open__contact-page-title">ОТДЕЛ ОПТОВЫХ ПРОДАЖ</h3>
        </div>

        <div class="open__contact-page-contacts container">

            <div class="open__contact-page-contacts-info">
                <div class="open__contact-page-contacts-info-address">
                    <img src="{{ asset('/assets/new/icons/contacts-location.png') }}" alt="location">
                    <p>Адрес: Минск, просп. Независимости, 177, 4-я секция, 6-й этаж, каб. 605 (БЦ Порт)</p>
                </div>
                <div class="open__contact-page-contacts-info-working">
                    <img src="{{ asset('/assets/new/icons/clock-hour.png') }}" alt="clock">
                    <p>Пн-Пт: с 9-00 до 17-30 Сб-Вс: выходной</p>
                </div>
                <div class="open__contact-page-contacts-info-phones">
                    <img src="{{ asset('/assets/new/icons/contacts-phone.png') }}" alt="phone">
                    <div>
                        <a href="tel:+375291262626">+375 (29) 126-26-26</a><br>
                        <a href="tel:+375295638228">+375 (29) 563-82-28</a><br>
                        <a href="tel:+375 297884896">+375 (29) 788-48-96</a>
                    </div>
                </div>
                <div class="open__contact-page-contacts-info-google">
                    <div class="open__contact-page-contacts-info-google-row">
                        <img src="{{ asset('/assets/new/icons/contacts-google.png') }}" alt="google">
                        <a href="https://maps.app.goo.gl/ELeL6eZQjpME4Ndc6"
                           class="link">
                            53.947097, 27.682168
                        </a>
                    </div>

                    <div class="open__contact-page-contacts-info-google-row">
                        <img src="{{ asset('/assets/new/icons/contacts-yandex.png') }}" alt="yandex">
                        <a href="https://yandex.by/maps/-/CLsGIW~C"
                           class="link">
                            53.945859, 27.682990
                        </a>
                    </div>
                </div>
            </div>
            <div class="open__contact-page-contacts-map">
                @include('includes.maps.open-sales')
            </div>

        </div>

        <div class="open__contact-page-title-block container">
            <img src="{{ asset('/assets/new/icons/conyacts-cart.png') }}" alt="icon cart">
            <h3 class="open__contact-page-title">ОТДЕЛ РОЗНИЧНЫХ ПРОДАЖ, ОФИС, СКЛАД, СЕРВИСНЫЙ ЦЕНТР (Г.МИНСК)</h3>
        </div>

        <div class="open__contact-page-contacts container">

            <div class="open__contact-page-contacts-info">
                <div class="open__contact-page-contacts-info-address">
                    <img src="{{ asset('/assets/new/icons/contacts-location.png') }}" alt="location">
                    <p>г.Минск, ул. Рогачевская, 14/14</p>
                </div>
                <div class="open__contact-page-contacts-info-working">
                    <img src="{{ asset('/assets/new/icons/clock-hour.png') }}" alt="clock">
                    <p>Пн-Пт: с 9-00 до 17-30 Сб-Вс: выходной</p>
                </div>
                <h4 class="open__contact-page-contacts-info-title">Отдел розничных продаж:</h4>
                <div class="open__contact-page-contacts-info-phones">
                    <img src="{{ asset('/assets/new/icons/contacts-phone.png') }}" alt="phone">
                    <div>
                        <a href="tel:+375291252626">+375 (29) 125-26-26</a><br>
                        <a href="tel:+375298762071">+375 (29) 876-20-71</a>
                    </div>
                </div>
                <h4 class="open__contact-page-contacts-info-title">Бухгалтерия:</h4>
                <div class="open__contact-page-contacts-info-phones">
                    <img src="{{ asset('/assets/new/icons/contacts-phone.png') }}" alt="phone">
                    <div>
                        <a href="tel:+375255003335">+375 (25) 500-33-35</a>
                    </div>
                </div>
                <div class="open__contact-page-contacts-info-mail">
                    <img src="{{ asset('/assets/new/icons/contacts-mail.png') }}" alt="mail">
                    <div>
                        <a href="mailto:1252626@alfagrad.com">1252626@alfagrad.com</a>
                    </div>
                </div>
                <div class="open__contact-page-contacts-info-phones">
                    <img src="{{ asset('/assets/new/icons/contacts-phone.png') }}" alt="phone">
                    <div>
                        <a href="tel:+375173886288">+375 (17) 388-62-88</a><br>
                        <div class="open__contact-page-contacts-messengers">
                            <a href="tel:+375291226677">+375 (29) 122-66-77</a>
                            <img class="telegram" src="{{ asset('/assets/new/icons/contacts-tg.png') }}" alt="tg">
                            <img class="viber" src="{{ asset('/assets/new/icons/contacts-viber.png') }}" alt="viber">
                            <img src="{{ asset('/assets/new/icons/contacts-watsapp.png') }}" alt="watsapp">
                        </div>
                        <a href="tel:+375173886288">+375 (17) 388-61-88 (Факс)</a>
                    </div>
                </div>
                <div class="open__contact-page-contacts-info-google">
                    <div class="open__contact-page-contacts-info-google-row">
                        <img src="{{ asset('/assets/new/icons/contacts-google.png') }}" alt="google">
                        <a href="https://www.google.by/maps/place/ООО+Альфасток/@53.9444444,27.7311446,674m/data=!3m1!1e3!4m13!1m7!3m6!1s0x0:0x0!2zNTPCsDU2JzQwLjAiTiAyN8KwNDQnMDAuMCJF!3b1!8m2!3d53.9444444!4d27.7333333!3m4!1s0x0:0x70af653367064500!8m2!3d53.944452!4d27.7332526"
                           class="link">
                            53°56′40″N, 27°44′E
                        </a>
                    </div>

                    <div class="open__contact-page-contacts-info-google-row">
                        <img src="{{ asset('/assets/new/icons/contacts-yandex.png') }}" alt="yandex">
                        <a href="https://yandex.by/maps/-/CPVZnE8Q"
                           class="link">
                            53.944446, 27.733403
                        </a>
                    </div>
                </div>
            </div>
            <div class="open__contact-page-contacts-map">
                @include('includes.maps.open-warehouse')
            </div>

        </div>

        <div class="open__contact-page-title-block container">
            <img src="{{ asset('/assets/new/icons/contacts-complaint.png') }}" alt="complaint">
            <h3 class="open__contact-page-title">ОТДЕЛ ПО РАБОТЕ С РЕКЛАМАЦИЯМИ</h3>
        </div>

        <div class="open__contact-page-contacts container">
            <div class="open__contact-page-contacts-info">
                <div class="open__contact-page-contacts-info-phones">
                    <img src="{{ asset('/assets/new/icons/contacts-phone.png') }}" alt="phone">
                    <div class="open__contact-page-contacts-messengers">
                        <a href="tel:+375333251154">+375 (33) 325-11-54</a>
                        <img class="telegram" src="{{ asset('/assets/new/icons/contacts-tg.png') }}" alt="tg">
                        <img class="viber" src="{{ asset('/assets/new/icons/contacts-viber.png') }}" alt="viber">
                        <img src="{{ asset('/assets/new/icons/contacts-watsapp.png') }}" alt="watsapp">
                    </div>
                </div>
            </div>
        </div>

        <div class="open__contact-page-title-block container">
            <img src="{{ asset('/assets/new/icons/contacts-administration.png') }}" alt="administration">
            <h3 class="open__contact-page-title">ОТДЕЛ ТОРГОВЛИ И УСЛУГ АДМИНИСТРАЦИИ ФРУНЗЕНСКОГО РАЙОНА</h3>
        </div>

        <div class="open__contact-page-contacts container">
            <div class="open__contact-page-contacts-info">
                <div class="open__contact-page-contacts-info-text">
                    <p>Номер лица уполномоченного рассматривать обращения покупателей в соответствии с законодательством об обращениях граждан и юридических лиц:</p>
                </div>
                <div class="open__contact-page-contacts-info-phones">
                    <img src="{{ asset('/assets/new/icons/contacts-phone.png') }}" alt="phone">
                    <div>
                        <a href="tel:+80172727384">+375 (17) 272-73-84</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="open__contact-page-title-block container">
            <img src="{{ asset('/assets/new/icons/contacts-document.png') }}" alt="document">
            <h3 class="open__contact-page-title">РЕКВИЗИТЫ</h3>
        </div>

        <div class="open__contact-page-contacts container">

            <div class="open__contact-page-contacts-info">
                <div class="open__contact-page-contacts-info-details">
                    <img src="{{ asset('/assets/new/icons/contacts-hand.png') }}" alt="hand">
                    <p class="open__contact-page-contacts-info-details-title">Общество с ограниченной ответственностью «Альфасад» (ООО «Альфасад»)</p>
                </div>
                <div class="open__contact-page-contacts-info-details-text">
                    <p>Магазин зарегистрирован в Торговом реестре Республики Беларусь от 15.01.2018 №402524</p>
                    <p>BY 48 PJCB 3012 0544 6810 0000 0933</p>
                    <p>в ОАО “Приорбанк” г. Минска</p>
                    <p>код банка PJCBBY2X (текущий, белорусские рубли)</p>
                </div>
                <div class="open__contact-page-contacts-info-details-text">
                    <p>ОКПО 501196345000</p>
                    <p>GLN 4812561900004</p>
                    <p>GLN пункта разгрузки 4812561900011</p>
                    <p>УНП 192987077</p>
                </div>
                <h4 class="open__contact-page-contacts-info-title">Наименование EDI-провайдера:</h4>
                <div class="open__contact-page-contacts-info-details-text">
                    <p>ООО “Современные технологии торговли”</p>
                </div>
            </div>
            <div class="open__contact-page-contacts-info-service">
                <h4 class="open__contact-page-contacts-info-title">Сервисный чат-бот: подскажет и поможет 24/7</h4>
                <img src="{{ asset('/assets/new/img/contacts-service-bot.jpg') }}" alt="service">
            </div>

        </div>
    </div>
@endsection

@section('scripts')
    @parent

    @vite(['resources/js/service_toggler.js'])
@endsection
