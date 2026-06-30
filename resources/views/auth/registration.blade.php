@extends('layouts.open')

@section('content')
    <div class="registration-page">
        <div class="container">

            <h1>Регистрация</h1>

            <div class="registration-page_form-block p-md-square">

                <x-messages></x-messages>

                <form method="post"
                      action="{{ route('register.store') }}">
                    <input type="hidden"
                           name="_token"
                           value="{{ csrf_token() }}">

                    <div class="registration-page_client-type-block">

                        <div>
                            Вы:
                            <span class="form-red-star">*</span>
                        </div>

                        <div>
                            <label>
                                <input type="radio"
                                       name="user_type"
                                       value="saler"
                                       id="js-saler"
                                       required>
                                Покупатель
                            </label>
                        </div>

                        <div>
                            <label>
                                <input type="radio"
                                       name="user_type"
                                       value="service"
                                       id="js-service"
                                       required>
                                Сервисный центр
                            </label>
                        </div>

                    </div>

                    <div class="registration-page_personal-data-block">

                        <div class="registration-page_personal-data">
                            <div class="title">
                                E-mail:
                                <span class="form-red-star">*</span>
                            </div>
                            <input type="email"
                                   id="js-email"
                                   name="email"
                                   required>
                        </div>

                        <div class="registration-page_personal-data pass">
                            <div class="title">
                                Пароль:
                                <span class="form-red-star">*</span>
                            </div>

                            <input type="password"
                                   name="password"
                                   id="password-input"
                                   class="password-field"
                                   minlength="6"
                                   required>
                            <div class="eye js-pass-eye"
                                 title="Показать/скрыть символы">
                                <img src="{{ asset('assets/img/eye.png') }}">
                            </div>
                        </div>

                        <div class="registration-page_personal-data">
                            <div class="title">
                                Фамилия Имя Отчество:
                                <span class="form-red-star">*</span>
                            </div>
                            <input type="text"
                                   name="name"
                                   required>
                        </div>

                        <div class="registration-page_personal-data">
                            <div class="title">
                                Должность:
                            </div>
                            <input type="text"
                                   name="position">
                        </div>

                    </div>

                    <div class="registration-page_company-data-block">

                        <div class="registration-page_personal-data">
                            <div class="title">
                                Наименование юр. лица:
                                <span class="form-red-star">*</span>
                            </div>
                            <input type="text"
                                   name="company_name"
                                   required>
                        </div>

                        <div class="registration-page_personal-data">
                            <div class="title">
                                УНП (9 цифр):
                                <span class="form-red-star">*</span>
                            </div>
                            <input type="text"
                                   name="unp"
                                   placeholder="9 цифр"
                                   required>
                        </div>

                        <div class="registration-page_personal-data">
                            <div class="title">
                                Телефон организации:
                                <span class="form-red-star">*</span>
                            </div>
                            <input type="text"
                                   class="contact_phone"
                                   name="contact_phone"
                                   required>
                        </div>

                        <div class="registration-page_personal-data">
                            <div class="title">
                                Телефон мобильный:
                            </div>
                            <input type="text"
                                   class="contact_phone"
                                   name="mobile_phone">
                        </div>

                    </div>
                    <div class="registration-page_terms">
                        Условия <a href="/pages/dogovor-publichnoy-oferty"
                           target="_blank">
                            <span class="text-main">Договора публичной оферты.</span>
                        </a>
                        {{-- 2025.07.24 Юрлица не выступают в качестве субъектов персональных данных. Поэтому согласие на обработку не требуется --}}
                        {{-- <label>
                            <input type="checkbox" id="terms-checkbox" name="terms" required>
                            Ознакомлен с
                            <a href="/pages/obrabotka-personalnyh-dannyh" target="_blank">
                                <span class="text-main">Политикой конфиденциальности</span>
                            </a>
                            и
                            <a href="/pages/dogovor-publichnoy-oferty" target="_blank">
                                <span class="text-main">Договором публичной оферты.</span>
                            </a>
                            Даю согласие на обработку своих персональных данных.
                        </label> --}}
                    </div>
                    <div class="registration-page_captha">

                        {{-- <div class="g-recaptcha" data-sitekey="6LdVq6cUAAAAAHUc7354t9xVIOmHHDzP2vSZ5FMS"></div> --}}

                    </div>

                    <div class="_registration-page_submit center">
                        <button class="color-main hover p-lg"
                                type="submit">Зарегистрироваться</button>
                    </div>

                </form>

            </div>

        </div>
    </div>
@endsection

@section('scripts')
    @parent

    <script type="text/javascript"
            src="{{ asset('assets/js/jquery.maskedinput.min.js') }}"></script>
    <script type="text/javascript">
        document.addEventListener('DOMContentLoaded', function() {
            const termsCheckbox = document.getElementById('terms-checkbox');
            const submitButton = document.getElementById('submit-button');

            termsCheckbox.addEventListener('change', function() {
                submitButton.disabled = !this.checked;
            });
        });

        $('.contact_phone').mask('+375 (99) 999-99-99');
    </script>

    @vite('resources/js/js-pass-eye.js')

    <script type="text/javascript"
            src="{{ asset('assets/js/register.js') }}"></script>

    <script src='https://www.google.com/recaptcha/api.js'></script>
@endsection
