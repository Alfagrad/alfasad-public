@props([
    'key',
    'ico' => null,
])

<div
    x-data="{ open: false }"
    @click.outside="open = false"
    @keydown.escape.window="open = false"
    class="header__contacts-mobile"
    {{ $attributes }}
>

    {{-- Триггер --}}
    <div
        @click="open = !open"
        class="header__contacts-dropdown"
    >

        {{-- Иконка слева --}}
        @if ($ico)
            <x-dynamic-component
                :component="'svg.' . $ico"
                class="w-6 h-6"
            />
        @endif

        {{-- Контент кнопки --}}
        <div class="header__contacts-dropdown-btn">
            {{ $trigger ?? $slot }}
        </div>

        {{-- Стрелка --}}
        <div
            class="btn__select-arrow"
            x-bind:class="{ 'rotate': open }"
        ></div>
    </div>

    {{-- Dropdown --}}
    <div
        x-show="open"
        x-transition
        x-cloak
        class="header__contacts-dropdown-content"
    >
        {{ $dropdown ?? '' }}
    </div>

</div>