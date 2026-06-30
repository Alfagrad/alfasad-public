<div {{ $attributes->merge(['class' => 'flex-col space-y-2 divide-y bg-white']) }}>

    {{-- <livewire:categories  /> --}}

    <div class="categories">

        <div class="big:hidden">
            <x-modal.close></x-modal.close>
        </div>

        <x-promo></x-promo>

        <ul class="hidden big:block">

            @foreach ($categories as $c)
                @continue(!$c->relationLoaded('childs') || $c->childs->count() <= 0)

                <div class="group cursor-pointer">

                    <x-menu.left_link :category="$c"
                                      :active="($category->id_1c ?? 0) == $c->id_1c"
                                      class="catalog-page_catalog-main-link group-hover:color-main"></x-menu.left_link>

                    <ul
                        class="custom-scrollbar relative z-10 ml-4 box-border hidden min-h-full w-max gap-4 bg-white p-sm big:absolute big:left-full big:top-0 big:ml-0 big:columns-2 big:shadow-lg big:p-lg big:group-hover:block">

                        @foreach ($c->childs as $cs)
                            <x-menu.left_sub_link :mainCode="$category->id_1c ?? 0"
                                                  :category="$cs"
                                                  class="text-sm" />

                            @if ($cs->relationLoaded('childs') && $cs->childs->count())
                                <ul class="ml-4">
                                    @foreach ($cs->childs as $css)
                                        <x-menu.left_sub_link :mainCode="$category->id_1c ?? 0"
                                                              :category="$css" />
                                    @endforeach
                                </ul>
                            @endif
                        @endforeach

                    </ul>

                </div>
            @endforeach

        </ul>

        <ul class="accordion big:hidden">

            @foreach ($categories as $c)
                @continue(!$c->relationLoaded('childs') || $c->childs->count() <= 0)

                <div class="">

                    <x-menu.left_link :category="$c"
                                      :active="($category->id_1c ?? 0) == $c->id_1c"
                                      class=""></x-menu.left_link>

                    <ul class="custom-scrollbar relative z-10 ml-4 box-border hidden max-h-0 w-max gap-4 bg-white p-sm">

                        @foreach ($c->childs as $cs)
                            <x-menu.left_sub_link :mainCode="$category->id_1c ?? 0"
                                                  :category="$cs"
                                                  class="text-sm" />

                            @if ($cs->relationLoaded('childs') && $cs->childs->count())
                                <ul class="ml-4">
                                    @foreach ($cs->childs as $css)
                                        <x-menu.left_sub_link :mainCode="$category->id_1c ?? 0"
                                                              :category="$css" />
                                    @endforeach
                                </ul>
                            @endif
                        @endforeach

                    </ul>

                </div>
            @endforeach

        </ul>

    </div>

</div>

@vite(['resources/js/categories.js', 'resources/js/items.js'])
