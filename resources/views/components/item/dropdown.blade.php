@props(['title', 'opened' => null, 'showMore' => 0])

<div {{ $attributes->merge(['class' => 'dropdown']) }}>

    @if (!$opened || $showMore > 0)
        <button class="flex-x-2"
                data-dropdown-trigger>
            <span class="font-bold">{{ $title }}</span>
            <x-svg.phones_arrow_ico class="h-1em transition-transform"></x-svg.phones_arrow_ico>
        </button>
    @else
        <span class="font-bold">{{ $title }}</span>
    @endif

    @if ($opened)
        <div {{ $opened->attributes->class(['']) }}>
            {{ $opened }}
        </div>
    @endif

    <div data-dropdown-content
         class="h-0 overflow-hidden transition-all">
        {{ $slot }}
    </div>

    @if ($showMore > 0)
        <button class="flex-x-2"
                data-dropdown-trigger>
            <span>
                <span class="dropdown__show-more font-bold">Показать еще {{ $showMore }}</span>
                <span class="dropdown__show-more font-bold">Скрыть</span>
            </span>
            <x-svg.phones_arrow_ico class="h-1em transition-transform"></x-svg.phones_arrow_ico>
        </button>
    @endif

</div>
