<a href="http://{{ $slot }}.by/" target="_blank" title="Сайт бренда {{ strtoupper($slot) }}"
    {{ $attributes->merge(['class' => '']) }}>
    {{ $slot }}.by
</a>
