@props(['title' => null, 'date' => null, 'image' => null, 'category_id_1c' => null,])

@if($category_id_1c)
    <div>

        @if ($image)
            <div class="link-image">
                <img src="{{ $image }}" alt="{{ $title }}">
            </div>
        @endif

        <div class="link-text">

            @if ($date)
                <div class="link-text-date">
                    {{ $date }}
                </div>
            @endif

            <div class="link-text-title">
                {{ $title }}
            </div>

            <div class="link-text-button">
                <a href="{{ route('catalogue.index', $category_id_1c) }}">
                    <p>Смотреть в каталоге</p>
                    <img src="{{ asset('assets/new/icons/arrow-right.png') }}" alt="arrow">
                </a>
            </div>

        </div>
    </div>
@else
    <a {{ $attributes->merge([]) }}>

        @if ($image)
            <div class="link-image">
                <img src="{{ $image }}" alt="{{ $title }}">
            </div>
        @endif

        <div class="link-text">

            @if ($date)
                <div class="link-text-date">
                    {{ $date }}
                </div>
            @endif

            <div class="link-text-title">
                {{ $title }}
            </div>
        </div>
    </a>
@endif