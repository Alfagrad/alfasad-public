@props(['item'])

<div {{ $attributes->merge(['class' => '']) }}>

    <div class='grid grid-cols-[auto_1fr]'>

        @php
            $scrollClass = $item->images->count() > 7 ? 'max-h-[560px] overflow-y-auto overflow-x-hidden' : '';
            if ($item->video && $item->images->count()>1) {
                $item->images->splice(1, 0, [$item->video]);
            };
        @endphp


        <div class="flex flex-col items-center gap-2">
            @if($item->video && $item->images->count()>1)
                <button class="arrow-up -rotate-90">
                    @include('svg.image_corner')
                </button>
                <div class="item-page_thumb-images_ max-h-[560px] overflow-y-auto overflow-x-hidden scroll-hidden">
                    @foreach ($item->images as $key => $image)
                        @if($key === 1)
                            <div id="slide-video"
                                class="video-item-page_thumb-element js-img"
                                style="margin: 0 3px;"
                                data-img-num="{{ $loop->iteration }}">
                                <div
                                    class="cat_ico cursor-pointer relative box-border hover:border border-main h-20 w-20 flex center group"
                                    title="Смотреть видео о товаре на Youtube" video="{{ $item->video }}">
                                    <img class="blur-xs" src="{{ $item->images[0]->image->sm }}">
                                    <img class="transition-all group-hover:grayscale absolute center" src="{{ asset('assets/img/youtube_ico.png') }}">
                                </div>
                            </div>
                        @else
                            <div class="item-page_thumb-element js-img"
                                data-img-num="{{ $loop->iteration }}">
                                <img src="{{ $image->image->sm }}">
                            </div>
                        @endif
                    @endforeach
                </div>

                <button class="arrow-down rotate-90">
                    @include('svg.image_corner')
                </button>
            @elseif($item->images->count()>1)
                <button class="arrow-up -rotate-90">
                    @include('svg.image_corner')
                </button>

                <div class="item-page_thumb-images_ max-h-[560px] overflow-y-auto overflow-x-hidden scroll-hidden">
                    @foreach ($item->images as $image)
                        <div class="item-page_thumb-element js-img"
                             data-img-num="{{ $loop->iteration }}">
                            <img src="{{ $image->image->sm }}">
                        </div>
                    @endforeach
                </div>

                <button class="arrow-down rotate-90">
                    @include('svg.image_corner')
                </button>
            @endif
        </div>


        <div class="grid grid-rows-[auto_1fr] gap-4">
            <x-item.labels :$item/>
            <div class="item-page_big-images js-big-images"
                 data-img-count="{{ $item->images->count() }}">

                @if ($item->images->count() > 1)
                    <div class="item-page_image-corner left js-left">
                        @include('svg.image_corner')
                    </div>
                @endif

                <div class="item-page_image">

                    @forelse($item->images as $key => $image)
                        @php
                            if ($loop->first) {
                                $disp = 'block';
                                $bcls = 'active';
                            } else {
                                $disp = 'none';
                                $bcls = '';
                            }
                        @endphp

                        @if ($key === 1 && $item->video)
                            <iframe src="https://www.youtube.com/embed/{{ $item->video }}"
                                title="YouTube video player"
                                frameborder="0"
                                data-big-img-nun="{{ $loop->iteration }}"
                                class="js-big-pic {{ $bcls }}"
                                style="display: {{ $disp }}; width: 100%; height: 100%"
                                muted
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen></iframe>
                        @else
                            <a href="{{ $image->image->big }}"
                                class="js-big-pic {{ $bcls }}"
                                data-fancybox='images'
                                data-caption="Изображение {{ $loop->iteration }}"
                                data-big-img-nun="{{ $loop->iteration }}"
                                style="display: {{ $disp }};">
                                    <div class="image-wrapper">
                                        <img class="object-contain"
                                            src="{{ $image->image->big }}">
                                    </div>
                            </a>
                        @endif

                    @empty
                        <img src="{{ asset('storage/no-image.jpg') }}">
                    @endforelse

                </div>

                @if ($item->images->count() > 1)
                    <div class="item-page_image-corner right js-right">
                        @include('svg.image_corner')
                    </div>
                @endif

            </div>
        </div>

    </div>
</div>
