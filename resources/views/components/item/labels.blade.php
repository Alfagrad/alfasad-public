<div class="center space-x-4">
    @if ($item->is_new_item == 1)
        <div class="color-main text-2xl font-semibold p-sm"
             title="Новинка">Новинка</div>
    @endif

    @if ($item->segment->IsCoreShield())
        <img src="/storage/icons/core-shield.png"
            class='cat_ico mr-4'
            alt="Усиленное покрытие"
            title="Усиленное покрытие">
    @endif

    @if ($item->segment->isProductOfTheYear())
        <img src="/storage/icons/product_of_the_year_ico.png"
             class=''
             alt="Продукт года"
             title="Продукт года">
    @endif
</div>
