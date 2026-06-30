@extends('layouts.open')

@section('content')
    <div class="registration-page">
        <div class="container">

            <h1>Вход</h1>

            <form class="flex-y-4" action="{{ route('login.post') }}" method="POST">

                @csrf

                <x-form.email></x-form.email>

                <x-form.password></x-form.password>

                <div class="grid-x-2">
                    <x-form.submit class='p-md'>Войти</x-form.submit>
                    <a href="{{ route('register.index') }}" class="btn-soft">Регистрация</a>
                </div>

            </form>

        </div>
    </div>
@endsection


@section('scripts')
    @parent

    <script type="text/javascript" src="{{ asset('assets/js/jquery.maskedinput.min.js') }}"></script>
    <script type="text/javascript">
        // маска для поля телефон
        $('.contact_phone').mask('+375 (99) 999-99-99');
    </script>


    <script type="text/javascript" src="{{ asset('assets/js/register.js') }}"></script>

    <script src='https://www.google.com/recaptcha/api.js'></script>
@endsection
