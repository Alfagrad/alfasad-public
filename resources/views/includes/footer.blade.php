<footer class="footer">
    <x-menu.left-mobile class="big:hidden" />
    <div class="footer__mobile">
        <ul class="footer__mobile-list">
            <li class="footer__mobile-list-item">
                <a href="{{ auth()->check() ?  route('profile.index') : route('home.index') }}">
                    <img src="{{ asset('assets/new/icons/header/user-icon.png') }}" alt="user" title="В кабинет - {{ profile()->company_name }}">
                </a>
                <span>Профиль</span>
            </li>
            @if (auth()->check())
                <li x-data class="footer__mobile-list-item">
                    <a @click="$dispatch('toggle-user-menu')"
                        href="javascript:void(0);" 
                        class="mobile-user-menu-trigger"
                        title="меню">
                        <img src="{{ asset('assets/new/icons/header/user-settings.png') }}" alt="user settings">
                    </a>
                    <span>Меню</span>
                </li>
            @else
                <li x-data class="footer__mobile-list-item">
                    <a @click="$dispatch('toggle-user-menu')"
                        href="{{route('home.index')}}" 
                        title="меню">
                        <img src="{{ asset('assets/new/icons/header/user-settings.png') }}" alt="user settings">
                    </a>
                    <span>Меню</span>
                </li>
            @endif
            <li class="js-categories-modal-trigger footer__mobile-list-item">
                <x-menu.burger_btn />
                <span>Каталог</span>
            </li>
            <li x-data class="footer__mobile-list-item">
                <a href="{{ route('catalogue.index', 'discount') }}" 
                    title="акции и скидки">
                    <img src="{{ asset('assets/new/icons/footer/discaunts.png') }}" alt="more button">
                </a>
                <span>Акции</span>
            </li>
            <li x-data class="footer__mobile-list-item">
                <a @click="$dispatch('toggle-mobile-menu')"
                    href="javascript:void(0);" 
                    class="js-mobile-menu-trigger"
                    title="меню">
                    <img src="{{ asset('assets/new/icons/footer/more-btn.png') }}" alt="more button">
                </a>
                <span>Еще</span>
            </li>
        </ul>
    </div>
    <div class="footer_info">
        <div class="footer_copyright">
            &copy; ООО «Альфасад» 2003 - {{ date('Y', time()) }}
        </div>
        <div class="footer__text">Официальный импортер брендов</div>
        <div class="footer__brands">
            <div><a href="https://katana.by/" target="_blank">KATANA</a></div>
            <div>ALTRON</div>
            <div><a href="https://skiper.by/" target="_blank">SKIPER</a></div>
            <div><a href="https://brado.by/" target="_blank">BRADO</a></div>
            <div><a href="https://spec-e.by/" target="_blank"></a>SPEC</div>
        </div>
    </div>

    <div class="footer_social-links-wrapper">
        <div class="footer_social-link">
            <a href="https://www.youtube.com/channel/UCfknEny_iCcCkTVyNqhvDXA/videos"
               target="_blank"
               title="Мы в Youtube"
               class="center flex">
                <img src="{{ asset('assets/new/icons/youtube-logo.png') }}"
                     alt="youtube icon"
                     width="19"
                     height="14">
                <span>YouTube</span>
            </a>
        </div>
        <div class="footer_social-link">
            <a href="https://www.instagram.com/skiper.by/"
               target="_blank"
               title="Мы в Instagram"
               class="center flex">
                <img src="{{ asset('assets/new/icons/inst_icon.png') }}"
                     alt="instagram icon"
                     width="15"
                     height="15">
                <span>Instagram</span>
            </a>
        </div>

        <div>
            <a href="mailto:alfagrad@alfagrad.com" class="footer_legal-address" style="margin-bottom: 0;">
                <img src="{{ asset('assets/new/icons/mail.png') }}"
                        alt="mail"
                        width="16"
                        height="14">
                <span>alfagrad@alfagrad.com</span>
            </a>
        </div>

        <div class="footer_phones">
            <a href="tel:<?php echo '+' . preg_replace('/\D/', '', setting('footer_city_phone')); ?>">
                <img src="{{ asset('assets/new/icons/telephone-call.png') }}"
                    alt="telephone call"
                    width="29"
                    height="16">
                <span>
                    {!! setting('footer_city_phone') !!}
                </span>
            </a>
        </div>

        <div class="footer_actual_address">
            <img src="{{ asset('assets/new/icons/location.png') }}" alt="location">
            <div>
                г. Минск, ул. Рогачевская 14/14
            </div>
        </div>
    </div>
    <div class="footer__personal-data">
        <div class="footer-map py-5 flex-x-8">
            <a href="{{ route('cookie.index') }}">Защита персональных данных</a>
            <a href="{{ route('profile.index') }}">Настройки cookie-файлов</a>
            <a href="{{ route('site-map') }}">Карта сайта</a>
        </div>
    </div>
    <a class="footer__anchor" href="javascript:void(0);">
        <img src="{{ asset('assets/new/icons/anchor.png') }}"
            alt="telephone call"
            width="29"
            height="16">
        <span>НАВЕРХ</span>
    </a>
</footer>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const anchorButton = document.querySelector('.footer__anchor');
        
        if (anchorButton) {
            anchorButton.addEventListener('click', (e) => {
                e.preventDefault();
                
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
        }
    });
</script>
@vite(['resources/js/categories.js'])