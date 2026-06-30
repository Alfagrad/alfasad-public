<div {{ $attributes->class(['categories fixed inset-0 w-screen h-screen bg-black/80 z-50 hidden opacity-0 c-pointer']) }}
     id="categories-mobile">

    <div class="absolute -left-full h-full w-10/12 cursor-default overflow-y-auto bg-white mobile-menu-wrapper">

        <div class="modal-close"></div>

        <div class="accordion catalogue__mobile-menu">

            <div>
                <button class="ic jb group-hover:color-main color-main-invert hover w-full font-bold flex-x-2 p-sm catalogue__mobile-menu-special-offers"
                        title="Специальные предложения">
                    <span class='text-left'>Специальные предложения</span>
                </button>

                <div class="hidden">
                    <x-promo></x-promo>
                </div>
            </div>

            @foreach ($categories as $c)
                @continue(!$hasChilds($c))

                <div>

                    <button class="ic jb group-hover:color-main color-main-invert hover w-full font-bold flex-x-2 p-sm"
                            title="{{ $c->name }}">
                        <span class='text-left'>{{ $c->name }}</span>
                    </button>

                    <ul class="custom-scrollbar relative z-10 ml-4 box-border hidden max-h-0 gap-4 bg-white p-sm">

                        <a {{ $attributesInstance($linkSubAttributes($c)) }}>
                            {{ $c->name }}
                        </a>

                        @foreach ($c->childs as $cs)
                            <a {{ $attributesInstance($linkSubAttributes($cs)) }}>
                                {{ $cs->name }}
                            </a>

                            @if ($hasChilds($cs))
                                <ul class="ml-4">
                                    @foreach ($cs->childs as $css)
                                        <a {{ $attributesInstance($linkSubAttributes($css)) }}>
                                            {{ $css->name }}
                                        </a>
                                    @endforeach
                                </ul>
                            @endif
                        @endforeach

                    </ul>

                </div>
            @endforeach

        </div>

    </div>

</div>
