<div class="open_header space-y-4 md:space-y-0">

    <div class="open_main-page_header_logo-line">
        <div class="open_main-page_header_logo-line-content">

            <div class="open_main-page_header_logo-line-logo">
                <x-not-auth.logo></x-not-auth.logo>
            </div>

            <div class="open_main-page_header_logo-line-info">
                <div class="open_main-page_header_logo-line-contacts">
                    <div class="open_main-page_header_logo-line-contacts-item">
                        <div>
                            <img src="{{ asset('assets/new/icons/login_phone.png') }}" alt="login user" title="вход">
                        </div>
                        <span>
                            <a href="tel:+375291262626">+375 (29) 126-26-26</a>
                        </span>
                    </div>
                    <div class="open_main-page_header_logo-line-contacts-item">
                        <div>
                            <img src="{{ asset('assets/new/icons/clock-hour.png') }}" alt="login user" title="вход">
                        </div>
                        <span>Пн. -Пт.  с 9.00 до 17.30</span>
                    </div>
                </div>

                <livewire:auth.login :key="'login-' . uniqid()" />
            </div>
        </div>
    </div>

    <div class="open_header_menu-line">
        <x-menu.open></x-menu.open>
    </div>
</div>
