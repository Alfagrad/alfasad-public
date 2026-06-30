<div x-data="{ show: false }"
    @toggle-mobile-menu.window="show = !show"
    @click.outside="
        if (!$event.target.closest('.js-mobile-menu-trigger')) {
            show = false
        } 
    "
     class="open_header_main-menu-block">

    <div class="open_header_main-menu-mobile">

        <div @click="show=!show"
             class="open_main-menu_burger-block hover center flex-x-2 p-sm"
             id="js-burger">

            <div class="open_main-menu_lines"
                 id="js-lines">
                <div class="hr-1"></div>
                <div class="hr-2"></div>
                <div class="hr-3"></div>
            </div>
        </div>

    </div>

    <nav class="open_header_main-menu relative"
        id="js-main-menu">

        <ul x-transition
            :class="{ 'open': show }"
            class="open_header_main-menu-items">
            <li class="open_header_main-menu-item">
                <a
                   href="{{ route(auth()->check() ? 'home.index' : 'open.index') }}"
                   @if (Route::currentRouteName() == 'open.index' || Route::currentRouteName() == 'home.index') class="active" @endif>
                    Главная
                </a>
            </li>
            <li class="open_header_main-menu-item">
                <a
                   href="{{ route('catalogue.index') }}"
                   @if (Route::currentRouteName() == 'catalogue.index') class="active" @endif>
                    Каталог
                </a>
            </li>
            <li class="open_header_main-menu-item">
                <a
                   href="{{ route('pages.show', ['alias' => 'delivery']) }}"
                   @if (Route::currentRouteName() == 'pages.show') class="active" @endif>
                    Доставка
                </a>
            </li>
            <li class="open_header_main-menu-item">
                <a
                   href="{{ route('for-dealers.index') }}"
                   @if (Route::currentRouteName() == 'for-dealers.index') class="active" @endif>
                    Дилерам
                </a>
            </li>
            <li class="open_header_main-menu-item">
                <a
                    href="{{ route('open.brand', ['alias' => 'brands']) }}"
                    @if (Route::currentRouteName() == 'open.brand') class="active" @endif>
                    Бренды
                </a>
            </li>
            <li x-data="{ show: false }"
                @click="show=!show"
                class="service-menu open_header_main-menu-item">
                <a href="#"
                   class="service-menu service-menu-link @if (Route::currentRouteName() == 'open.service' ||
                           Route::currentRouteName() == 'open.service.documents' ||
                           Route::currentRouteName() == 'open.erip' ||
                           Route::currentRouteName() == 'cookie.index' ||
                           Route::currentRouteName() == 'catalogue.spare-parts' ||
                           Route::currentRouteName() == 'repair.status')  active  @endif">
                    Сервис
                    <span class="ml-4 h-[12px] rotate-90">
                        <x-svg.arrow class='group-hover:fill-white' />
                    </span>
                </a>

                <ul x-show="show"
                    x-cloak
                    x-transition
                    class="service-sub-menu z-10">
                    <li class="service-sub-menu-item">
                        <a href="{{ route('open.service', ['alias' => 'addresses']) }}">
                            Адреса Сервисных Центров
                        </a>
                    </li>
                    <li class="service-sub-menu-item">
                        <a href="{{ route('open.service.documents', ['alias' => 'documents']) }}">
                            Документы
                        </a>
                    </li>
                    <li class="service-sub-menu-item">
                        <a href="{{ route('cookie.index') }}">
                            Защита персональных данных
                        </a>
                    </li>
                    <li class="service-sub-menu-item">
                        <a href="{{ route('open.erip', ['alias' => 'erip']) }}">
                            Оплата через ЕРИП
                        </a>
                    </li>
                    <li class="service-sub-menu-item">
                        <a href="{{ route('repair.status') }}">
                            Проверить статус ремонта
                        </a>
                    </li>
                    <li class="service-sub-menu-item">
                        <a href="{{ route('catalogue.spare-parts') }}">
                            Запчасти
                        </a>
                    </li>
                </ul>

            </li>
            <li x-data="{ showMenuVacancy: false }"
                class="vacancy-menu open_header_main-menu-item relative">
                    <a
                        href="{{ route('open.employes', ['alias' => 'employes']) }}"
                        class="service-menu service-menu-link @if (Route::currentRouteName() == 'open.employes' ||
                                                                    Route::currentRouteName() == 'open.vacancy') active @endif">
                        Наши сотрудники
                    </a>
                    <span
                        class="ml-4 h-[12px] rotate-90"
                        @click="showMenuVacancy = !showMenuVacancy">
                        <x-svg.arrow class='group-hover:fill-white' />
                    </span>

                <ul x-show="showMenuVacancy"
                    x-cloak
                    x-transition
                    class="vacancy-sub-menu z-10">
                    <li class="service-sub-menu-item">
                        <a href="{{ route('open.vacancy') }}">
                            Вакансии
                        </a>
                    </li>
                </ul>
            </li>

            <li class="open_header_main-menu-item">
                <a
                   href="{{ route('providers.index') }}"
                   @if (Route::currentRouteName() == 'providers.index') class="active" @endif>
                    Поставщикам
                </a>
            </li>

            <li class="open_header_main-menu-item">
                <a
                   href="{{ route('open.contact', ['alias' => 'contacts']) }}"
                   @if (Route::currentRouteName() == 'open.contact') class="active" @endif>
                    Контакты
                </a>
            </li>
        </ul>
        <div 
            :class="{ 'open': show }" 
            @click="show = false"
            x-cloak 
            class="mobile-menu-bg"></div>
    </nav>

    <div class="header__contacts">
        <img src="{{ asset('assets/new/icons/login_phone.png') }}" alt="phones" title="контакты">
        <x-dropdown.btn
            key="contacts"
        >
            {{-- ТРИГГЕР --}}
            <x-slot name="trigger">
                <img src="{{ asset('assets/new/icons/header/viber_icon.png') }}" alt="viber" title="viber" style="width: 15px;">
                <a href="javascript:void(0)">+375 (29) 126-26-26</a>
            </x-slot>
            {{-- DROPDOWN --}}
            <x-slot name="dropdown">
                <div class="header__contacts-dropdown-item">
                    <img src="{{ asset('assets/new/icons/header/a1.png') }}" alt="a1" title="a1">
                    <a href="tel:+375291262626">+375 (29) 126-26-26</a>
                </div>
                <div class="header__contacts-dropdown-item">
                    <img src="{{ asset('assets/new/icons/header/mts.png') }}" alt="mts" title="mts">
                    <a href="tel:+375295638228">+375 (29) 563-82-28</a>
                </div>
            </x-slot>
        </x-dropdown.btn>
    </div>

</div>
