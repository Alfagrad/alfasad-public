@props(['mainCode', 'category', 'prevent'])

<a {{ $attributes->merge(['class' => 'p-xs left:p-sm color-main-invert hover block text-inherit']) }}
   {{-- @if ($prevent) wire:click.prevent="link('{{ $category->uuid }}')" @endif --}}
   data-id='{{ $category->id_1c }}'
   href="{{ route('catalogue.index', $category->id_1c) }}"
   title="{{ $category->name }}">
    {{ $category->name }}
</a>

{{-- <li {{ $attributes->merge(['class' => 'p-xs left:p-sm color-main-invert hover']) }}
    @class(['active' => $mainCode == $category->id_1c])>
    <a @if ($prevent) wire:click.prevent="link('{{ $category->uuid }}')" @endif
       href="{{ route('catalogue.index', $category->id_1c) }}"
       title="{{ $category->name }}"
       class="text-inherit">
        {{ $category->name }}
    </a>
</li> --}}
