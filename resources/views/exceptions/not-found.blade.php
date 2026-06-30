@extends('layouts.wide')

@section('content')
    <div class="container h-full lg:flex-x-8 center grid-area-e">
        <img src="{{ img('worker.png') }}" alt="" class="hidden lg:block">
        <div class="flex-y-8 center">
            <img src="{{ img('404.png') }}" alt="">
            <div class="uppercase text-stone text-3xl font-bold">Страница не найдена</div>
            <a href="{{ route('open.index') }}" class="hover:drop-shadow-lg" title="Вернуться на главную">
                <img src="{{ img('button_on_main.png') }}" alt="">
            </a>
            <div class="flex center">
                <img src="{{ img('phone.png') }}" alt="" class="mr-4">
                <x-phone_link class="text-stone">{!! setting('header_city_phone_1') !!}</x-phone_link>
            </div>
        </div>
    </div>
@endsection
