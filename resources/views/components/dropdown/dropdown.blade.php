@props(['breakpoint' => 'xl', 'invert' => true])

<ul {{ $attributes->merge(['class' => '']) }} x-data="dropdown('{{ $breakpoint }}', '{{ $invert ? true : false }}')" x-bind="root">
    {{ $slot }}
</ul>
