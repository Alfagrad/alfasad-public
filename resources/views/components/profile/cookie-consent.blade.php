@php
    $btn = 'color-main hover w-40 p-md border border-main';
@endphp

<div x-data="{ details: false }"
     {{ $attributes->merge(['class' => 'relative cookie_consent']) }}>

    <div class="">
        Для работы сайта используются технические и целевые cookie-файлы. Нажимая кнопку "Принять все", Вы соглашаетесь
        на обработку всех cookie-файлов. <a href="{{ route('cookie.index') }}"
           class="hover-opacity text-main">Политика обработки cookie-файлов</a>
    </div>

    @if (cookieConsentManager()->exists)
        <p>{{ cookieConsentManager()->message() }}</p>
    @endif

    <div class="flex flex-col space-x-0 space-y-1 md:flex-row md:space-x-2 md:space-y-0">
        <div class="">
            <button @click="details=!details"
                    class="hover-opacity w-40 border border-solid border-breezy-dark p-md">Подробнее</button>
        </div>

        @if (!cookieConsentManager()->rejected())
            <form action="{{ route('cookie.reject') }}"
                  method="post"
                  class="relative w-fit">
                @csrf
                <button class="hover-opacity w-40 border border-solid border-breezy-dark p-md">Отказать</button>
            </form>
        @endif

        @if (!cookieConsentManager()->accepted())
            <form action="{{ route('cookie.accept') }}"
                  method="post"
                  class="relative w-fit">
                @csrf
                <button class="{{ $btn }}">Принять все</button>
            </form>
        @endif

    </div>

    <form x-show="details"
          x-cloak
          x-transition
          {{-- @click.outside="details=false" --}}
          class="space-y-2"
          method='POST'
          action={{ route('cookie.store') }}>
        @csrf
        <input type="hidden"
               name="mandatory"
               value="1">
        <div class="font-bold">Как на сайте используются cookie-файлы</div>
        <div class="">
            На сайте общества с ограниченной ответственностью «Альфасад» (220015, Республика Беларусь, г.Минск, ул.
            Пономаренко, д.41, ком. 206, УНП 192987077) используются технические и целевые cookie-файлы.
            Изменить выбор настроек обработки cookie-файлов или отозвать предоставленное согласие можно в интерфейсе
            сайта (кнопка «настроить cookie-файлов»).
            Для получения подробной информации об использовании cookie-файлов на нашем сайте и механизме реализации
            прав смотрите <a class='hover-opacity text-main'
               href="{{ route('cookie.index') }}">Политику обработки cookie-файлов</a>.</div>
        <div x-data="{ open: false }">
            <div class='flex-x-2'>
                <label class="flex-x-2">
                    <input type="checkbox"
                           checked
                           disabled>
                    <div class="font-bold">Технические (обязательные) cookie-файлы</div>
                </label>
                <div @click="open=!open"
                     :class="!open ? '' : 'rotate-180'"
                     class="c-pointer arrowed transition-transform"></div>
            </div>
            <div x-show="open"
                 x-cloak
                 x-transition
                 class="">
                Для использования технических cookie-файлов согласие пользователя не требуется, поскольку они
                необходимы для надлежащего функционирования сайта. Правовые основания использования: абз. 20 ст. 6
                Закона Республики Беларусь от 7 мая 2021 г. № 99-З «О защите персональных данных» и абз. 2 ч. 2 ст.
                36 Закона Республики Беларусь от 10 ноября 2008 г. № 455-З «Об информации, информатизации и защите
                информации».</div>
        </div>
        <div x-data="{ open: false }">
            <div class='flex-x-2'>
                <label class="flex-x-2">
                    <input type="checkbox"
                           name="target"
                           value="1">
                    <div class="font-bold">Целевые cookie-файлы</div>
                </label>
                <div @click="open=!open"
                     :class="!open ? '' : 'rotate-180'"
                     class="c-pointer arrowed transition-transform"></div>
            </div>
            <div x-show="open"
                 x-cloak
                 x-transition
                 class="">
                Мы хотим использовать информацию о взаимодействии пользователя с нашим сайтом с помощью
                аналитических платформ. Это позволит проанализировать Ваше взаимодействие с сайтом, что поможет
                улучшить нашу деятельность.
                <span class='text-main'>Отключение целевых cookie-файлов не позволит сделать наш сайт
                    удобнее.</span>
            </div>
        </div>
        <button type="submit"
                class="color-main hover-opacity p-md">Сохранить выбор</button>
    </form>

</div>

@vite(['resources/js/cookie_consent.js'])
