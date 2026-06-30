@props(['key' => null, 'title' => null, 'route' => null])

<section {{ $attributes->merge([]) }}>

    @if ($title)
        @if ($route)
            <a href="{{ route($route) }}"
                class="main-page__left-block-title">{{ $title }}</a>
        @else
            <div class="main-page__left-block-title">{{ $title }}</div>
        @endif

    @endif

    <div class="flex-grow custom-scrollbar content-wrapper">

        {{ $slot }}

    </div>

</section>
