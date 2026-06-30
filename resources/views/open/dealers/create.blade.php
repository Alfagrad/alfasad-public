<style>
    .providers-form textarea {
        margin-top: 5px;
        padding: 10px 20px;
        box-sizing: border-box;
        border: 1px solid lightgrey;
        border-radius: 5px;
        width: 100%;
        resize: none;
        /* Запрещает изменять размер вручную */
        overflow: hidden;
        /* Прячем полосу прокрутки */
    }
</style>
@extends('layouts.open')
@section('content')
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/intl-tel-input@25.2.1/build/css/intlTelInput.css">
    <div class="container">
        <main class="providers-form">
            <h1>Стать оптовым партнером Альфасад</h1>
            <h4>Заполните Ваши контактные данные и мы с Вами свяжемся в течении одного рабочего дня</h4>
            @if (session()->has('provider-success'))
                <div class="provider-success">
                    {{ session()->get('provider-success') }}
                </div>
            @endif
            <form action="{{ route('for-dealers.store') }}"
                  method="post">
                {{ csrf_field() }}
                <label class="">
                    Название юрлица:
                    <input type="text"
                           name="company"
                           placeholder="Название юрлица"
                           value="{{ old('company') }}">
                    @if ($errors->has('company'))
                        <div class="error">
                            {{ $errors->first('company') }}
                        </div>
                    @endif
                </label>
                <label class="">
                    Ваше ФИО:
                    <input type="text"
                           name="name"
                           placeholder="Ваше ФИО"
                           value="{{ old('name') }}">
                    @if ($errors->has('name'))
                        <div class="error">
                            {{ $errors->first('name') }}
                        </div>
                    @endif
                </label>
                <label class="">
                    Ваш email:
                    <input type="text"
                           name="email"
                           placeholder="Ваш email"
                           value="{{ old('email') }}">
                    @if ($errors->has('email'))
                        <div class="error">
                            {{ $errors->first('email') }}
                        </div>
                    @endif
                </label>
                <label class="">
                    Ваш номер телефона для связи:<br>
                    <input type="text"
                           class="phone-mask"
                           name="phone"
                           placeholder="Ваш номер телефона"
                           value="{{ old('phone') }}">
                    @if ($errors->has('phone'))
                        <div class="error">
                            {{ $errors->first('phone') }}
                        </div>
                    @endif
                </label>

                <label class="">
                    Комментарий:
                    <textarea type="text"
                              name="comment"
                              id="autoExpand"
                              placeholder="Комментарий"
                              value="">{{ old('comment') }}</textarea>
                    @if ($errors->has('comment'))
                        <div class="error">
                            {{ $errors->first('comment') }}
                        </div>
                    @endif
                </label>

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

                <br>

                <input type="submit"
                       onclick="ym(98204496,'reachGoal','zayavka_diler')"
                       value="Отправить форму">
            </form>
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@25.2.1/build/js/intlTelInput.min.js"></script>
@endsection
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const textarea = document.getElementById('autoExpand');
        if (textarea) {
            textarea.addEventListener('input', function() {
                this.style.height = 'auto'; // Сброс высоты перед пересчётом
                this.style.height = (this.scrollHeight) +
                    'px'; // Устанавливаем высоту в зависимости от контента
            });
        }
    });
</script>
@vite('resources/js/input-tel.js')
