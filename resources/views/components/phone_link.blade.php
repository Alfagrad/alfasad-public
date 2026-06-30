<a href="tel:{{ '+' . preg_replace('/\D/', '', $slot) }}" {{ $attributes->merge(['class' => '']) }}>
    {!! $slot !!}
</a>
