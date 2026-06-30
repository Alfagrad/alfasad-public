<style>
    #email:focus,#name:focus {
        box-shadow: 0 0 5px rgb(174 13 54 / var(--tw-bg-opacity)); /* Легкая тень */
    }

</style>

<div x-show="show" id="get-best-selling__popup" class="get-best-selling__popup fixed left-0 top-0 w-full h-screen z-50 bg-black bg-opacity-70">
    <div id="get-best-selling__popup-wrapper" class="get-best-selling__popup-wrapper">
        <h3 class="get-best-selling__popup-title">ПОЛУЧИТЕ СПИСОК САМЫХ ПРОДАВАЕМЫХ ТОВАРОВ</h3>
        <form action="{{ route('get-best-selling.submit') }}"
        class="get-best-selling__form"
        method="post"
        id="get-best-selling-form">
        {{ csrf_field() }}
            <div id="close-popup" class="absolute top-[5px] right-[5px] bg-transparent border-none cursor-pointer text-main text-3xl">&times;</div>
            <div class="text-sm mt-2" id="popup-form" novalidate>
                <input 
                    type="text" 
                    id="name" 
                    name="name"
                    placeholder="ИМЯ"
                    class="text-base w-full focus:brightness-90 focus:outline-none" 
                    required 
                    style="transition: border-color 0.3s ease-in-out;">
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="ЭЛЕКТРОННАЯ ПОЧТА"
                    class="text-base w-full focus:brightness-90 focus:outline-none"
                    required
                    style="transition: border-color 0.3s ease-in-out;">
                <div id="success-message" style="display: none; color: green; margin-top: 5px;margin-bottom: 5px;">
                    Запрос успешно отправлен!
                </div>
                <div id="error-message" style="display: none; color: red; margin-top: 10px;margin-bottom: 5px;">
                    Произошла ошибка при отправке данных.
                </div>

                {{-- ReCaptcha --}}
                <script src="https://www.google.com/recaptcha/api.js"
                        async
                        defer></script>
                <div class="g-recaptcha"
                     data-sitekey="{{ config('recaptcha.site_key') }}"></div>
                @if ($errors->has('g-recaptcha-response'))
                    <div class="error">
                        {{ $errors->first('g-recaptcha-response') }}
                    </div>
                @endif
                <button type="submit" class="get-best-selling__form-button">Отправить</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/animejs@3.2.1/lib/anime.min.js"></script>
@vite('resources/js/get_best_selling.js')