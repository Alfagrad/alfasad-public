<style>
    .providers-form textarea {
        margin-top: 5px;
        padding: 10px 20px;
        box-sizing: border-box;
        border: 1px solid lightgrey;
        border-radius: 5px;
        width: 100%;
        resize: none; /* Запрещает изменять размер вручную */
        overflow: hidden; /* Прячем полосу прокрутки */
    }
</style>
@extends('layouts.open')
@section('content')
    <div class="container">
        <main class="providers-form">
            <h1>Станьте нашим поставщиком</h1>
            <h4>Заполните Ваши контактные данные и мы с Вами свяжемся в течении одного рабочего дня</h4>
            @if (session()->has('provider-success'))
                <div class="provider-success">
                    {{ session()->get('provider-success') }}
                </div>
            @endif
            <form action="{{ route('providers.store') }}" method="post">
                {{ csrf_field() }}
                <label class="">
                    Название компании:
                    <input type="text" name="company" placeholder="Название компании">
                    @if ($errors->has('company'))
                        <div class="error">
                            {{ $errors->first('company') }}
                        </div>
                    @endif
                </label>
                <label class="">
                    Ваше ФИО:
                    <input type="text" name="name" placeholder="Ваше ФИО">
                    @if ($errors->has('name'))
                        <div class="error">
                            {{ $errors->first('name') }}
                        </div>
                    @endif
                </label>
                <label class="">
                    Ваш E-Mail:
                    <input type="text" name="email" placeholder="Ваш E-Mail">
                    @if ($errors->has('email'))
                        <div class="error">
                            {{ $errors->first('email') }}
                        </div>
                    @endif
                </label>
                <label class="">
                    Ваш номер телефона для связи:
                    <input type="text" name="phone" placeholder="Ваш номер телефона">
                    @if ($errors->has('phone'))
                        <div class="error">
                            {{ $errors->first('phone') }}
                        </div>
                    @endif
                </label>
                <label>
                    Комментарий:
                    <textarea type="text" name="comment" placeholder="Комментарий" id="autoExpand"></textarea>
                    @if ($errors->has('comment'))
                        <div class="error">
                            {{ $errors->first('comment') }}
                        </div>
                    @endif
                </label>
                <input type="submit" value="Отправить форму">
            </form>
        </main>
    </div>
@endsection
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const textarea = document.getElementById('autoExpand');
        if (textarea) {
            textarea.addEventListener('input', function () {
                this.style.height = 'auto'; // Сброс высоты перед пересчётом
                this.style.height = (this.scrollHeight) + 'px'; // Устанавливаем высоту в зависимости от контента
            });
        }
    });
</script>
