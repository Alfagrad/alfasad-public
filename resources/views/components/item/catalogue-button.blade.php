@props(['icon' => '', 'grayscale' => true])

<a {{ $attributes }}>
    <img class="inline-block h-4 align-middle {{ $grayscale ? 'grayscale-btn' : '' }}"
        src="{{ asset('assets/img/' . $icon) }}" alt="">
</a>
