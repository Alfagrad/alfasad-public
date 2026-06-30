<div class='cart-actions relative z-50'>

    <div class="_cart-manipulate-block absolute top-0 border border-stone-light bg-white p-md">

        {{-- <div class="title-block"> --}}
        <div class="title arrowed whitespace-nowrap">Переместить/копировать товары...</div>
        {{-- </div> --}}

        <div class="_drop-down-block grid h-0 grid-cols-[auto_1fr] gap-2 overflow-hidden">

            <div class="col-span-2 p-1"></div>

            <x-cart.relocate title="Перенести в:"
                             :carts="profile()->carts"
                             :$cartId
                             :action="route('cart.move-selected')"
                             method="moveTo"></x-cart.relocate>
            <x-cart.relocate title="Копировать в:"
                             :carts="profile()->carts"
                             :$cartId
                             :action="route('cart.copy-selected')"
                             method="copyTo"></x-cart.relocate>

            <x-cart.action class="col-span-2"
                           buttonClass='bg-stone-light'
                           :action="route('cart.delete-selected')">Удалить выбранное из корзины</x-cart.action>

            @if ($cartId != profile()->cart->main()->id)
                <x-cart.action class="col-span-2"
                               buttonClass='bg-stone-light'
                               :action="route('cart.swap')">Поменять местами с Основной</x-cart.action>
            @endif

        </div>

    </div>

</div>
