@php
    if (session('in_home')) {
        $style_par = 'block';
    } else {
        $style_par = 'none';
    }
@endphp

<div x-data="{ show: false }">

    <a @guest x-on:click.prevent="show=true" @endguest href="{{ route('home.index') }}"
        class="open_main-page_header_dealer-enter js-dealer-enter" title="Вход / Регистрация дилера">
        <div class="open_main-page_header_svg">
            @include('svg.enter_ico')
        </div>
        <div class="open_main-page_header_dealer-text">Вход / Регистрация</div>
    </a>

    <div x-show="show" x-cloak class="open_popup _js-popup-login" style="display: {{ $style_par }};">

        <div class="open_popup_wrapper">

            <livewire:login />

        </div>
    </div>

</div>
