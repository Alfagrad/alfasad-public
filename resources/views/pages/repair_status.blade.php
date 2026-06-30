@extends('layouts.wide')

@section('content')
    <div class="open_service-repare-status-page grid-area-e">

        <div class="url-line">

            <div class="brad-crumbs container">

                <a href="{{ route('home.index') }}">Главная</a> &raquo; <span>Проверить статус ремонта</span>

            </div>

        </div>

        @include('includes.forms.repair-status')

    </div>
@endsection

@vite(['resources/js/get_repair.js'])

@section('scripts')
    @parent

    {{-- @vite(['resources/js/get_repair.js']) --}}
@endsection
