@extends('layouts.wide')

@section('content')
    <div class="cart-page grid-area-e">
        <div class="container">

            {{-- <x-breadcrumbs><strong>Корзина</strong></x-breadcrumbs> --}}

            {{-- @if (profile()->isDealer())
                <livewire:cart-dealer />
            @else
                <livewire:cart-service />
            @endif --}}

            {{-- <div id="cart-items"></div> --}}

            @yield('carts')
            @yield('items')
            @yield('order')

        </div>

    </div>

    {{-- Всплывающее окно видео Youtube --}}
    @include('includes.popups.youtube')

    {{--    @include('cart.popups.add_new_cart') --}}

    @if (session('note'))
        @include('includes.popups.note')
    @endif
@endsection

@section('scripts')
    @parent

    @vite(['resources/js/new_cart.js', 'resources/js/cart.js'])

    <script>
        window.orderData = {
            success: @json(session('success', false)),
        };
    </script>

    {{-- <script type="text/javascript"
            src="{{ asset('assets/js/new_cart.js').'?v='.config('constants.version') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/js/youtube.js').'?v='.config('constants.version') }}"></script>
    <script type="text/javascript"
            src="{{ asset('assets/js/picture_zoom.js').'?v='.config('constants.version') }}"></script>
    <script type="text/javascript"
            src="{{ asset('assets/js/item_card_line_togglers.js').'?v='.config('constants.version') }}"></script>
    <script type="text/javascript"
            src="{{ asset('assets/js/filters_line.js').'?v='.config('constants.version') }}"></script>
    <script type="text/javascript"
            src="{{ asset('assets/js/togglers.js').'?v='.config('constants.version') }}"></script> --}}
@endsection
