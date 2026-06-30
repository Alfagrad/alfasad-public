<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">
    <title>AlfaStok</title>
    @yield('title')

    <link rel="shortcut icon"
          type="image/png"
          href="{{ asset('favicon.ico') }}">

    @vite(['resources/scss/app.scss', 'resources/scss/private.scss', 'resources/scss/public.scss'])

</head>

<body class='flex min-h-screen flex-col'>

    <livewire:messages />
    <livewire:feedback />

    @include('includes.headers.header')

    <div class="grow">
        @yield('content')
    </div>

    @include('includes.footer')

    @if (session('note'))
        <x-modal :show="true">

            {!! session('note') !!}

        </x-modal>
    @endif

    @include('includes.popups.forgot_pass')

    <x-profile.cookie-consent-modal />

    @vite(['resources/js/app.js', 'resources/js/jquery-ui.min.js', 'resources/js/jquery-ui-touch.js', 'resources/js/main_page_slider.js'])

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
