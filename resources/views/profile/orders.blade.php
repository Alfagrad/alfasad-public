@extends('layouts.wide')

@section('content')
    <div class="page grid-area-e">

        <div class="container">

            <div class="cabinet-page">

                @include('profile.menu')

                <h1>История заказов</h1>

                <div class="history-block overflow-auto">

                    @foreach ($orders as $order)
                        <div x-data="{ show: false }"
                             class="">

                            <div class="history-page_order-header-line _js-order-block">
                                <div class="order-number js-items-block-button"
                                     title="Развернуть">
                                    Заказ №{{ $order->id }}
                                </div>
                                <div class="order-date">
                                    Создан {{ date('d.m.Y', strtotime($order->created_at)) }}
                                </div>
                                @include($orderPriceView, compact('order'))
                                <div class="arrow-block _js-items-block-button">
                                    <div @click="show=!show"
                                         class="svg js-svg"
                                         title="Развернуть">
                                        @include('svg.arrow')
                                    </div>
                                </div>
                            </div>

                            <div x-show="show"
                                 x-cloak
                                 x-transition
                                 class="history-page_items-block-wrapper js-items-block">

                                @include($orderInfoView, compact('order'))
                            </div>

                        </div>
                    @endforeach

                </div>

                @include('includes.pagination.default', ['paginator' => $orders])

            </div>

        </div>

    </div>
@endsection

@section('scripts')
    @parent

    <script type="text/javascript"
            src="{{ asset('assets/js/new_profile.js') }}"></script>
@endsection
