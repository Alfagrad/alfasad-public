<div class="categories">

    <div class="big:hidden">
        <x-modal.close></x-modal.close>
    </div>

    <x-promo :$prevent></x-promo>

    <ul class="hidden big:block">

        @foreach ($this->categories as $c)
            @continue(!$c->relationLoaded('childs') || $c->childs->count() <= 0)

            <div class="group cursor-pointer">

                <x-menu.left_link :category="$c"
                                  :active="($category->id_1c ?? 0) == $c->id_1c"
                                  :$prevent
                                  class="catalog-page_catalog-main-link group-hover:color-main"></x-menu.left_link>

                <ul {{-- class="hidden peer-focus/category:block big:group-hover:block big:left-full custom-scrollbar relative big:absolute big:top-0 z-10 p-sm big:p-lg box-border shadow-lg min-h-full big:w-[768px] bg-white big:columns-2 gap-4 ml-4 big:ml-0"> --}}
                    class="custom-scrollbar relative z-10 ml-4 box-border hidden min-h-full w-max gap-4 bg-white p-sm big:absolute big:left-full big:top-0 big:ml-0 big:columns-2 big:shadow-lg big:p-lg big:group-hover:block">

                    @foreach ($c->childs as $cs)
                        <x-menu.left_sub_link :mainCode="$category->id_1c ?? 0"
                                              :category="$cs"
                                              :$prevent
                                              class="text-sm" />

                        @if ($cs->relationLoaded('childs') && $cs->childs->count())
                            <ul class="ml-4">
                                @foreach ($cs->childs as $css)
                                    <x-menu.left_sub_link :mainCode="$category->id_1c ?? 0"
                                                          :category="$css"
                                                          :$prevent />
                                @endforeach
                            </ul>
                        @endif
                    @endforeach

                </ul>

            </div>
        @endforeach

    </ul>

    <ul class="accordion big:hidden">

        @foreach ($this->categories as $c)
            @continue(!$c->relationLoaded('childs') || $c->childs->count() <= 0)

            <div class="">

                <x-menu.left_link :category="$c"
                                  :active="($category->id_1c ?? 0) == $c->id_1c"
                                  :$prevent
                                  class=""></x-menu.left_link>

                <ul
                    class="custom-scrollbar relative z-10 ml-4 box-border hidden max-h-0 min-h-full w-max gap-4 bg-white p-sm">

                    @foreach ($c->childs as $cs)
                        <x-menu.left_sub_link :mainCode="$category->id_1c ?? 0"
                                              :category="$cs"
                                              :$prevent
                                              class="text-sm" />

                        @if ($cs->relationLoaded('childs') && $cs->childs->count())
                            <ul class="ml-4">
                                @foreach ($cs->childs as $css)
                                    <x-menu.left_sub_link :mainCode="$category->id_1c ?? 0"
                                                          :$prevent
                                                          :category="$css" />
                                @endforeach
                            </ul>
                        @endif
                    @endforeach

                </ul>

            </div>
        @endforeach

    </ul>

    {{-- <ul class="">

        @foreach ($this->categories as $c)
            @if (!$c->relationLoaded('childs') || $c->childs->count() <= 0)
                @continue
            @endif

            <div x-data="categories" x-bind="{{ $click ?? false ? 'click' : 'hover' }}" x-cloak
                class="group cursor-pointer">

                <x-menu.left_link :category="$c" :active="($category->id_1c ?? 0) == $c->id_1c"
                    class="catalog-page_catalog-main-link group-hover:color-main"></x-menu.left_link>

                <ul x-bind="subcategories"
                    class="big:left-full custom-scrollbar relative big:absolute big:top-0 z-10 p-sm left:p-lg box-border shadow-lg min-h-full big:w-[768px] bg-white big:columns-2 gap-4">

                    @foreach ($c->childs as $cs)
                        <x-menu.left_sub_link :mainCode="$category->id_1c ?? 0" :category="$cs" class="text-base" />

                        @if ($cs->relationLoaded('childs') && $cs->childs->count())
                            <ul class="ml-6">
                                @foreach ($cs->childs as $css)
                                    <x-menu.left_sub_link :mainCode="$category->id_1c ?? 0" :category="$css" />
                                @endforeach
                            </ul>
                        @endif
                    @endforeach

                </ul>

            </div>
        @endforeach

    </ul> --}}

</div>

@vite(['resources/js/categories.js'])
