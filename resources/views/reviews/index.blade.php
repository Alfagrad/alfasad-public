@extends('layouts.wide')

@section('content')
    <div class="page grid-area-e">
        {{-- @include('general.header')
        @include('general.nav')
        @include('general.bcrumb') --}}
        <section class="s-main-wrapper article">
            <div class="container">
                <div class="wrapper white-bg-wrapper">
                    <div class="brad-crumbs">
                        <a href="{{ route('home.index') }}">Главная</a>
                        »
                        <a href="{{ route('reviews.index') }}">Обзоры</a>
                    </div>
                    <h1>Обзоры</h1>
                    <div class="divide-y bg-white">
                        @foreach ($reviews as $r)
                            <div class="p-lg md:grid gap-1 grid-cols-12">
                                <div class="col-span-3 max-w-52">
                                    <a class="" href="{{ route('reviews.show', ['review' => $r->alias]) }}">
                                        {{-- <img src="{{ asset($imageResize->resize($r->path_image, 300, 200)) }}"
                                                alt="{{ $r->title }}"> --}}
                                        <img class="max-w-fit object-contain" src="{{ $r->image }}"
                                            alt="{{ $r->title }}">
                                    </a>
                                </div>
                                <div class="col-span-9 flex-y-2">
                                    <div class="text-stone">{{ $r->created_at->format('d.m.Y') }}</div>
                                    <a class="font-bold text-xl"
                                        href="{{ route('reviews.show', ['review' => $r->alias]) }}">{{ $r->title }}</a>
                                    <div class="text-stone">{{ $r->description }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="wrapper pagination">
                        {{ $reviews->links() }}
                        {{-- @include('pagination.default', ['paginator' => $reviews]) --}}
                    </div>


                </div>
            </div>
        </section>
        <!--MAIN WRAPPER END-->
        {{-- @include('general.footer')
        @include('general.popups') --}}
    </div>
    {{-- @include('general.scripts') --}}
@endsection
