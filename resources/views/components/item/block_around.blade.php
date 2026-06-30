@props(['before', 'content', 'after'])

<div {{ $attributes->class('contents w-full') }}>

    <div class="ic je flex text-right">{{ $before }}</div>

    <div {{ $content->attributes->merge(['class' => 'col-span-2 text-2xl text-center']) }}>
        {{ $content }}
    </div>

    <div class="ic flex">{{ $after }}</div>

</div>
