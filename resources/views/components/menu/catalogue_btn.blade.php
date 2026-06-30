@php
    $isCatalogue = str(request()->path())->startsWith('catalogue');
@endphp

<div class="catalogue-btn">

    <nav x-data="{
        openMenu: false,
    }"
         class="hidden">
        <x-dropdown.dropdown breakpoint="middle"
                             :invert="false"
                             class='catalogue-btn__dropdown'>
            <x-dropdown.trigger :arrow="false">
                <button @click.prevent.stop="openMenu = !openMenu" class="catalogue-btn__btn">
                    <x-menu.burger_btn />
                </button>
            </x-dropdown.trigger>
            <ul x-show="openMenu"
                @click="if (!$el.contains($event.target)) open = false"
                x-transition
                x-cloak
                class="absolute top-full z-10 flex flex-col border border-stone-light bg-white shadow-lg">
    
                @if(isset($menu) && !empty($menu))
                    @foreach ($menu as $m)
                        @if ($m->link)
                            @if (!$m->subMenu->count())
                                @middleware(null, $m->link)
                                    <li @class([
                                        'color-main-invert hover h-full text-base center',
                                        'active' =>
                                            $m->link == '/' . Request::segment(1) . '/' . Request::segment(2) ||
                                            $m->link == '/' . Request::segment(1),
                                    ])>
                                        <a href="{{ $m->link }}"
                                        class="block w-full leading-7 p-sm big:p-md"
                                        title="{{ $m->name }}"
                                        @if ($m->new_window) target="_blank" @endif>{{ $m->name }}
                                        </a>
                                    </li>
                                @endmiddleware
                            @else
                                <li x-data="{ open: false, timeOpen: null }"
                                    x-on:mouseover="timeOpen = setTimeout(()=>open=true, 100)"
                                    x-on:mouseover.away="clearTimeout(timeOpen);open=false"
                                    class="color-main-invert hover relative h-full text-base">
                                    <a href="#"
                                    title="{{ $m->name }}"
                                    class="ic relative text-nowrap leading-7 flex-x-1 p-sm middle:flex-x-2 big:p-md">
                                        <span class="">{{ $m->name }}</span>
                                        <x-svg.arrow class='h-3 group-hover:fill-white' />
                                    </a>
                                    <ul x-show="open"
                                        x-cloak
                                        x-transition
                                        class="absolute left-full top-0 z-20 border-b-4 border-main bg-white shadow-lg middle:left-0 middle:top-auto">
                                        @foreach ($m->subMenu as $sM)
                                            @middleware(null, $sM->link)
                                                <li
                                                    class="color-main-invert hover @if ($sM->link == '/' . Request::segment(1) . '/' . Request::segment(2)) {{ 'active' }} @endif text-stone-dark">
                                                    <a href="{{ $sM->link }}"
                                                    class="block text-nowrap p-sm"
                                                    @if ($m->new_window) target="_blank" @endif>{{ $sM->name }}</a>
                                                </li>
                                            @endmiddleware
                                        @endforeach
                                    </ul>
                                </li>
                            @endif
                        @endif
                    @endforeach
                @endif
    
            </ul x-bind="item">
        </x-dropdown.dropdown>
    </nav>
    
    
    <a href="{{ route('catalogue.index') }}"
       @class(['catalogue-btn__link'])
       title="Каталог продукции">
       <span>КАТАЛОГ</span>
    </a>
    
    <div @class([
        'js-categories-modal-trigger',
    ])
         title="Каталог продукции">
        <span>КАТАЛОГ</span>
    </div>
    
    <x-menu.left-mobile class="big:hidden" />
</div>

@vite(['resources/js/categories.js'])
