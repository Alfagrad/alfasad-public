<div {{ $attributes->class(['categories']) }}
     id="categories-modal">

    <div class="main-block__body-categories w-10/12 cursor-default overflow-y-auto bg-white mobile-menu-wrapper">

        <div class="main-block__left-block-categories">
            <div class="group cursor-pointer">
                <a href="javascript:void(0)"
                 class="catalog-page_catalog-main-link group-hover:color-main flex-x-2 ic jb p-sm big:p-md text-nowrap text-ellipsis overflow-hidden"
                 style="font-weight: 600;">
                    Специальные предложения
                </a>
                <div class="main-block__right-block-categories-wrapper">
                    <div class="main-block__right-block-categories">
                        <x-promo></x-promo>
                    </div>
                </div>
            </div>

            @foreach ($categories as $c)
                @continue(!$hasChilds($c))

                <div class="group cursor-pointer">

                    <a
                    {{ $attributesInstance($linkAttributes($c))->class([
                        'catalog-page_catalog-main-link group-hover:color-main flex-x-2 ic jb p-sm big:p-md text-nowrap text-ellipsis overflow-hidden',
                    ]) }}>
                        {{ $c->name }}
                    </a>

                    <div class="main-block__right-block-categories-wrapper">
                        <ul class="main-block__right-block-categories">

                            @foreach ($c->childrenWithItems as $cs)
                                <a {{ $attributesInstance($linkSubAttributes($cs))->class([
                                    'active-category' => $isActive($cs),
                                ]) }}>
                                    {{ $cs->name }}
                                </a>

                                @if ($hasChilds($cs))
                                    <ul class="ml-4">
                                        @foreach ($cs->childrenWithItems as $css)
                                            <a {{ $attributesInstance($linkSubAttributes($css))->class([
                                    'active-category' => $isActive($css),
                                ]) }}>
                                                {{ $css->name }}
                                            </a>
                                        @endforeach
                                    </ul>
                                @endif
                            @endforeach

                        </ul>
                    </div>

                </div>
            @endforeach

        </div>

    </div>

</div>
