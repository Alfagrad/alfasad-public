<div>

    <div x-data="{ show: false }" class="cart-buttons">

        <div class="cart-buttons-block">
            <div class="title">Корзины:</div>

            @foreach ($this->carts as $cart)
                <div wire:click="setCartId({{ $cart->id }})"
                    class="cart-button  @if ($cart->id == $cartId) {{ 'active' }} @endif">
                    {{ $cart->name }}
                </div>
            @endforeach

            <div @click="show=true" class="cart-button add">Создать корзину</div>

            @if ($this->carts->count() > 1)
                <div class="cart-button del" wire:click="delete"
                    @if ($this->cart()->items->count() > 0) wire:confirm="В {{ $this->cart()->name }} корзине есть товары. Удалить корзину вместе с товарами?"
                    @else wire:confirm="Удалить корзину {{ $this->cart()->name }}?" @endif>
                    Удалить корзину
                </div>
            @endif

        </div>

        <div x-show="show" x-cloak x-transition class="popup">

            <div class="popup_wrapper">

                <div @click.away="show=false" class="popup_info-block">

                    <div @click="show=false" class="popup_close-button">×</div>

                    <div class="popup_logo">
                        <img src="{{ asset('assets/img/logo.jpg') }}" alt="Alfastok logo">
                    </div>

                    <div class="popup_title"></div>

                    <div class="popup_form-wrapper">

                        <form class="popup_form" method="post" action="{{ route('cart.store') }}">

                            {{ csrf_field() }}
                            <input type="hidden" name="profile_id" value="{{ profile()->id }}">

                            <div class="popup_input">
                                <input type="text" name="cart_name" placeholder="Введите имя корзины" required>
                            </div>

                            <div class="popup_button">
                                <button type="submit">Сохранить</button>
                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>


    </div>

</div>
