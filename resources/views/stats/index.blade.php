@extends('layouts.wide')

@section('scripts')
    @parent

    @vite(['resources/js/stats.js'])
@endsection

@section('content')
    <div class="page grid-area-e stats-page">
        <div class="container">
            <h1>Статистика визитов</h1>

            <div class="grid grid-cols-1 md:grid-cols-[1fr_2fr] gap-4">
                @include('stats.filter')
                <table id="stats" class="display w-full"></table>
            </div>
        </div>
    </div>
@endsection
