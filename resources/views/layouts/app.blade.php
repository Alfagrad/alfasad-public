<!DOCTYPE html>
<html lang="ru">

<head>

    @php
        // версия для кэшируемых скриптов
        // $version = 'v='.date('Ymd');
        $version = config('constants.version');

        //если находимся в корзине, обновляем страницу каждые 15 мин
        $url = $_SERVER['REQUEST_URI'];
        $url = explode('?', $url);
        $url = $url[0];
        if ($url == '/cart-page') {
            echo "

    <meta http-equiv='Refresh' content='900' />
        ";
        }

    @endphp

    <meta http-equiv="content-type"
          content="text/html"
          charset="utf-8" />
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token"
          content="{{ csrf_token() }}">

    <title>Alfastok.by</title>
    <meta name="description"
          content="Компания Альфасад - первый импортер в Республику Беларусь садовой техники, строительного оборудования и инструмента торговых марок Brado, Skiper, Katana, Spec, Darc, Welt.">
    <meta name="title"
          content="Alfastok.by">

    <link rel="shortcut icon"
          type="image/png"
          href="{{ asset('favicon.ico') }}">

    @vite(['resources/scss/app.scss', 'resources/scss/private.scss', 'resources/scss/public.scss'])

    @section('css')
    @show

</head>

<body class="min-h-screen flex-y">

    <livewire:messages />
    <livewire:feedback />

    <x-alerts></x-alerts>

    @if (profile()->isDealer())
        @include('includes.headers.header')
    @else
        @include('includes.headers.service')
    @endif

    <div class="main-block grow">
        @yield('content')
    </div>
    @include('includes.popups.wished-not-found')
    @include('includes.footer')

    <x-profile.cookie-consent-modal />

    @vite(['resources/js/app.js', 'resources/js/home_page_resizer.js', 'resources/js/home_page_right_block_handler.js',])

    @section('scripts')
    @show

    <!-- Yandex.Metrika counter -->
    @if (cookieConsentManager()->accepted())
        <script type="text/javascript">
            (function(m, e, t, r, i, k, a) {
                m[i] = m[i] || function() {
                    (m[i].a = m[i].a || []).push(arguments)
                };
                m[i].l = 1 * new Date();
                for (var j = 0; j < document.scripts.length; j++) {
                    if (document.scripts[j].src === r) {
                        return;
                    }
                }
                k = e.createElement(t), a = e.getElementsByTagName(t)[0], k.async = 1, k.src = r, a.parentNode.insertBefore(
                    k, a)
            })
            (window, document, "script", "https://mc.yandex.ru/metrika/tag.js", "ym");

            ym(98204496, "init", {
                clickmap: true,
                trackLinks: true,
                accurateTrackBounce: true,
                webvisor: true,
                ecommerce: "dataLayer"
            });
        </script>
        <noscript>
            <div><img src="https://mc.yandex.ru/watch/98204496"
                     style="position:absolute; left:-9999px;"
                     alt="" />
            </div>
        </noscript>
    @endif
    <!-- /Yandex.Metrika counter -->

</body>

</html>
