@extends('layouts.wide')

@section('content')
    <div class="page grid-area-e">
        <section class="s-main-wrapper article">
            <div class="container">
                <div class="bg-white">
                    <div class="brad-crumbs">
                        <a href="{{ route('home.index') }}">Главная</a>
                        »
                        <a href="{{ route('reviews.index') }}">Обзоры</a>
                        »
                        <span>{{ $article->title }}</span>
                    </div>
                    <h1>{{ $article->title }}</h1>
                    <article>
                        {!! $article->content !!}
                    </article>
                </div>
            </div>
        </section>
    </div>
@endsection
