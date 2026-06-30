@extends('layouts.wide')

@section('content')
    <div class="main-page">
        <div class="main-page__banner mb-2 hidden">
            <a class="main-page__banner-link" href="/catalogue/discount">
                <img src="{{ asset('assets/img/banner-home-page-discounts.jpg') }}" alt="banner">
            </a>
        </div>
        <div class="bg-white">

            <div x-data="{ show: 'news' }">

                <div class="main-page__content">

                    <div class="main-page__left-block">
                        <x-promo></x-promo>
                    </div>
                    
                    <x-home.section title="Обзоры"
                                    key='reviews'
                                    route='reviews.index'
                                    class="main-page__left-block-reviews">
                        @foreach ($reviewItems as $item)
                            <x-home.link href="{{ route('reviews.show', $item->alias) }}"
                                        date="{{ \Carbon\Carbon::parse($item->created_at)->format('d.m.Y') }}"
                                        title="{{ $item->title }}"
                                        image="{{ $item->image }}"
                                        class="main-page__left-block-review"></x-home.link>
                        @endforeach
                    </x-home.section>
                    
                    <div class="main-page_actions-block">
                        <x-home.section key='news'
                                        route='news.index'
                                        class="main-page__news-block">
                            <div class="main-page_actions-block-wrapper js-action-block h-[1080px]">
                                @if ($blockNews->count())
                                    <div class="main-page_actions-block_news space-y-4">
                                        @foreach ($blockNews as $n)
                                            <div class="main-page_actions-block_news-element relative">
                                                <a href="{{ $n->getRouteName() }}"
                                                   title="Смотреть подробнее">
                                                    <img src="{{ $n->image_md }}">
                                                    <div class="main-page_actions-block_news-content-wrapper">
                                                        <div class="main-page_actions-block_news-content">
                                                            <div class="main-page_actions-block_news-date">
                                                                {{ $n->created_at->format('d.m.Y') }}
                                                            </div>
                                                            <div class="main-page_actions-block_news-text">
                                                                {{ $n->title }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </x-home.section>
                    </div>

                    <div class='main-page__right-block'>

                        <x-home.section title="Поступления"
                                        key='arrivals'
                                        class='main-page__right-block-arrivals'>
                            @foreach ($receipts as $item)
                                <x-home.link href="{{ route('catalogue.index', $item->category_id_1c) }}"
                                             title="{{ $item->category_name }}"
                                             date="{{ \Carbon\Carbon::parse($item->receipt_date)->format('d.m.Y') }}"
                                             category_id_1c="{{ $item->category_id_1c }}"></x-home.link>
                            @endforeach
                        </x-home.section>
                    </div>
                </div>

            </div>

        </div>
    </div>
    @if (session('note'))
        @include('includes.popups.note')
    @endif
@endsection

@section('scripts')
    @parent
    @vite(['resources/js/new_cart.js'])
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const banner = document.querySelector('.main-page_actions-block_news-element a[href="https://www.alfastok.by/catalogue/21650"]');

            if (banner) {
                 banner.addEventListener('click', function(e) {
                    e.preventDefault();

                    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
                    const targetUrl = banner.getAttribute('href');

                    fetch('{{ route('profile.info') }}', {
                        method: 'POST',
                        headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                        },
                    })
                    .then(response => response.json())
                    .then(data => {
                        window.location.href = targetUrl;
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        window.location.href = targetUrl;
                    });
                });
            }
        });
    </script>
@endsection
