@extends('layouts.open')
@section('title')
    <title>Насосы</title>
    <meta name="description" content="Купить оптом садово-строительную технику в Беларуси и России">
    <style>
        .pulse-button {
            color: white;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.3s ease;
            animation: pulse-animation 1.5s infinite ease-in-out;
        }

        .pulse-button:hover {
            animation: none; /* Останавливаем анимацию пульсации при наведении */
            transform: scale(1.1); /* Увеличиваем кнопку при наведении */
        }

        @keyframes pulse-animation {
            0% {
                transform: scale(1);
                opacity: 1;
            }
            50% {
                transform: scale(1.1);
                opacity: 0.8;
            }
            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        .items-block {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); /* Увеличена минимальная ширина */
            gap: 20px;
        }

        .items-block_element {
            border-radius: 8px;
            padding: 16px;
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            text-align: center;
            transition: transform 0.3s, box-shadow 0.3s;
            height: 100%; /* Задаем максимальную высоту */
        }


        .items-block_element_item-pic {
            padding: 30px;
            position: relative;
        }

        .items-block_element_item-pic img {
            max-width: 100%;
            height: auto;
            transition: 0.3s;
        }

        .items-block_element_item-header {
            padding: 20px 5px;
            color: #fff;
            font-weight: bold;
        }

        .items-block_element_item-description {
            margin-top: 10px;
            line-height: 1.4;
            text-align: left;
            flex-grow: 1; /* Блок с описанием будет растягиваться */
            display: flex;
            flex-direction: column;
        }

        .items-block_element_charcteristics {
            font-size: 12px;
            display: flex; /* Флекс-контейнер для выравнивания элементов в одну строку */
            flex-wrap: wrap; /* Если текста много, он будет переноситься */
            gap: 3px; /* Отступы между элементами */
            margin-top: 30px;
        }

        .items-block_element_charcteristics strong {
            margin-right: 5px; /* Отступ между названием характеристики и значением */
        }


        .items-block_element_button {
            margin-top: 10px;
            padding: 20px;
            color: #fff;
            text-transform: uppercase;
            cursor: pointer;
            transition: 0.3s;
        }
    </style>
@endsection
@section('content')
    <div class="relative bg-cover bg-center h-max"
         style="background-image: url('{{ asset('https://alfastok.by/storage/ut_1c8/item-images/nasosy-dealers-bg.png') }}');">
        <!-- Затемнение фона для контраста текста -->

        <div class="absolute inset-0 bg-black bg-opacity-50"></div>

        <!-- Контент внутри контейнера -->
        <div class="container" style="padding: 20px;">
            <div class="relative z-11 flex flex-col items-start justify-center h-full text-left text-white">
                <!-- Текст в столбик -->
                <div class="flex flex-col space-y-4">
                    <span class="text-5xl xs:text-3xl font-bold">Надежный</span>
                    <span class="text-5xl xs:text-3xl font-bold">поставщик</span>
                    <span class="text-5xl xs:text-3xl font-bold">садово-строительного</span>
                    <span class="text-5xl xs:text-3xl font-bold">оборудования</span>
                </div>

                <!-- Квадраты -->
                <div class="flex flex-row mt-8">
                    <!-- Первый квадрат -->
                    <div class="bg-black p-4">
                        <p>Узнайте выгодные условия</p>
                        <p class="mt-5">+375 44 778 48 64<br>
                            WhatsApp</p>
                    </div>
                    <!-- Второй квадрат -->
                    <div class="bg-main p-4">
                        <p>Узнайте о бонусном соглашении</p>
                        <p class="mt-5">alfagrad@alfagrad.com</p>
                    </div>

                </div>

            </div>
        </div>

    </div>
    <div class="mt-12" style="display: flex; justify-content: center; align-items: center;">
        <a href="{{ route('for-dealers.create') }}" target="_blank" class="color-main pulse-button"
           style="padding: 20px 40px; border-radius: 5px; text-align: center;"
           onclick="ym(98204496,'reachGoal','zayavka_diler');">СТАТЬ ДИЛЕРОМ</a>
    </div>
    <div class="container">
        <div class="items-block">
            @foreach($items as $item)
                <div class="items-block_element">
                    <div class="items-block_element_item-pic">
                        @if(!empty($item->image_mid) && Storage::disk('alfastokBy')->exists('/ut_1c8/item-images/'.$item->image_mid))
                            <img src="{{Storage::disk('alfastokBy')->url('/ut_1c8/item-images/'.$item->image_mid)}}"
                                 alt="404" loading="lazy">
                        @else
                            <img src="https://alfastok.by/storage/no-image.jpg" alt="">
                        @endif
                    </div>
                    <div class="items-block_element_item-header bg-main">
                        <div class="items-block_element_decor bg-main"></div>
                        <div class="items-block_element_item-header-txt">
                            {{$item->name}}
                        </div>
                    </div>

                    <div class="items-block_element_item-description">
                        <div class="items-block_element_short-description">
                            {{$item->content}}
                        </div>
                        <div class="items-block_element_charcteristics">
                            @foreach($item->characteristics as $char)
                                <strong>{{ $char->name }}</strong>: <span>{{ $char->pivot->value }}</span>
                            @endforeach
                        </div>
                    </div>

                    <a href="{{route('for-dealers.create')}}" class="items-block_element_button bg-main">
                        Узнать цену
                    </a>
                </div>
            @endforeach
        </div>
        <div class="pagination">
            {{ $items->links('vendor.pagination.tailwind') }}
        </div>
    </div>
    <main class="providers flex flex-col items-center justify-center">
        <section class="video">
            <div class="video__foreground">
                <h1>Развивайтесь вместе с нами</h1>
                Все для дачи, стройки, сада никуда ходить не надо!
                <a href="{{ route('for-dealers.create') }}" title="Стать дилером"
                   onclick="ym(98204496,'reachGoal','zayavka_diler');" class="pulse-button">Стать дилером</a>
            </div>
            <div class="header-bg"></div>
            <iframe
                src="https://www.youtube.com/embed/lEtGhXVMxy0?playlist=lEtGhXVMxy0&controls=0&modestbranding=1&showinfo=0&fs=0&rel=0&autoplay=1&mute=1&loop=1"
                title="YouTube video player" frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                allowfullscreen
                loading="lazy"
                width="560"
                height="315"></iframe>
        </section>
    </main>
@endsection

@section('scripts')
    @parent
@endsection
