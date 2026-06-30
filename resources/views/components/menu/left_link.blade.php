@props(['category', 'active'])

<a href="{{ route('catalogue.index', $category->id_1c) }}"
   title="{{ $category->name }}"
   data-id="{{ $category->id_1c }}"
   {{ $attributes->class([
       'hidden big:flex-x-2 ic jb p-sm big:p-md text-nowrap text-ellipsis overflow-hidden',
       'active' => $active,
   ]) }}>
    {{ $category->name }}
    {{-- <div class="w-3 big:-rotate-90">
        <x-svg.phones_arrow_ico class='h-1em transition-transform group-hover:rotate-180 group-hover:fill-white' />
    </div> --}}
</a>

<button class="ic jb group-hover:color-main w-full font-bold flex-x-2 p-sm big:hidden"
        title="{{ $category->name }}">
    <span class='text-left'>{{ $category->name }}</span>
    {{-- <div class="w-3 big:-rotate-90">
        <x-svg.phones_arrow_ico class='h-1em transition-transform group-hover:rotate-180 group-hover:fill-white' />
    </div> --}}
</button>
