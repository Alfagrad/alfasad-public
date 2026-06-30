@props(['title' => '', 'price' => 0, 'oldPrice' => null])

<div {{ $attributes->class(['items-end']) }}>
    <div class="text-base font-thin text-stone">{{ $title }}</div>
    <div class="text-3xl font-bold">
        <div>{{ $price }}</div>
        @if ($oldPrice)
            <div class="line-through">{{ $oldPrice }}</div>
        @endif
    </div>
</div>
