<div {{ $attributes->class(['categories']) }}>

    <div class="main-block__left-block">
        <x-menu.catalogue_btn />
        <div class="hidden lg:block">
            <x-promo></x-promo>
        </div>
    </div>

    <ul class="hidden lg:block">

        @foreach ($categories as $c)
            @continue(!$hasChilds($c))

            <div class="group cursor-pointer">

                <a
                   {{ $attributesInstance($linkAttributes($c))->class([
                       'catalog-page_catalog-main-link group-hover:color-main flex-x-2 ic jb p-sm big:p-md text-nowrap text-ellipsis overflow-hidden',
                       'active' => $isActive(),
                   ]) }}>
                    {{ $c->name }}
                </a>

                <ul
                    class="main-block__left-block-menu custom-scrollbar">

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

    </ul>

</div>
