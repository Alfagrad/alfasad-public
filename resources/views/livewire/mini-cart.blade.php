<div class="main-navigation_mini-cart-block w-cart js-mini-cart-block">

    <div class="main-navigation_mini-cart-block-wrapper">
        <div>
            <a title="Корзина"
                href="{{ route('cart.index') }}">
                <img src="{{ asset('assets/new/icons/header/buy-cart.png') }}" alt="cart">
            </a>
    
            <div class="main-navigation_mini-cart-counter-wrapper">
                <div class="main-navigation_mini-cart-counter">
                    <span class="js-mini-cart-count">{{ $positions }}</span>
                </div>
            </div>
        </div>
    </div>


    @if (profile()->role->isClient())
        <div class="main-navigation_mini-cart-price cart-count">
            <a href="{{ route('cart.index') }}">
                <span class="js-mini-cart-price">{{ price($sum) }}</span> руб.
            </a>
        </div>

        <div class="title js-mini-cart-title"
             style="display: none;">
            Жми! В корзинах: позиций - {{ $positions }}, товаров - {{ $amounts }}, на сумму {{ price($sum) }}
            руб
        </div>
    @endif

</div>
