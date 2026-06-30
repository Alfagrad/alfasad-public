@extends('cart.index')

@section('carts')
    <div class="cart-title">
        Корзина <strong>&laquo;<span>{{ $cart->name }}</span>&raquo;</strong>:
        <strong><span class='js-positions-sum'>{{ $items->count() }}</span></strong> позиций,
        <strong><span class='js-items-sum'>{{ $items->sum('pivot.count') }}</span></strong>
        товаров, на сумму <strong><span class='js-sum'>
                {{ $sumToPay }}
                {{-- {{ price($sum = collect($itemOrders)->sum('item_sum_price')) }} --}}
            </span></strong> руб.
    </div>

    <div class="flex-wrap flex-x-2">

        {{-- Переключение корзины --}}
        @foreach (profile()->cart->all() as $cartOther)
            <x-cart.action action="{{ route('cart.select') }}"
                           :buttonClass="['cart-button', 'active' => $cartOther->id == $cartId]"
                           :cart="$cartOther->id">{{ $cartOther->name }}</x-cart.action>
        @endforeach

        {{-- Удаление корзины --}}
        @if ($cartId != profile()->cart->main()->id)
            <x-cart.action action="{{ route('cart.delete') }}"
                           onsubmit="return confirm('Вы уверены что хоите удалить корзину {{ $cart->name }}?');"
                           buttonClass="cart-button del"
                           :cart="$cart->id">Удалить корзину</x-cart.action>
        @endif

        {{-- Создание корзины --}}
        <div x-data="{ show: false }">
            <div @click="show=true"
                 class="cart-button add">Создать корзину</div>
            <div x-show="show"
                 x-cloak
                 x-transition
                 class="popup">

                <div class="popup_wrapper">

                    <div @click.away="show=false"
                         class="popup_info-block">

                        <div @click="show=false"
                             class="popup_close-button">×</div>

                        <div class="popup_logo">
                            <img src="{{ asset('assets/img/logo.jpg') }}"
                                 alt="Alfastok logo">
                        </div>

                        <div class="popup_title"></div>

                        <div class="popup_form-wrapper">

                            <form class="popup_form"
                                  method="post"
                                  action="{{ route('cart.store') }}">

                                {{ csrf_field() }}
                                <input type="hidden"
                                       name="profile_id"
                                       value="{{ profile()->id }}">

                                <div class="popup_input">
                                    <input type="text"
                                           name="cart_name"
                                           placeholder="Введите имя корзины"
                                           required>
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

    {{-- <livewire:carts></livewire:carts> --}}
@endsection

@section('items')
    <x-catalogue.cart :$cartId
                      :items="$itemOrders"></x-catalogue.cart>

    <div class="cart-total-line relative z-10 flex justify-between bg-stone-light p-4">

        <x-cart.actions :$cartId />

        <div class="result-info-block_ text-xl flex-x-2">
            <div>Итого:</div>
            <div><span class="js-weight-sum font-bold">{{ $items->sum->cart_sum_weight }}</span> кг</div>
            <div><span class="js-sum font-bold">{{ price($itemOrders->sum('item_sum_price')) }}</span> руб.</div>
        </div>

    </div>
@endsection

@section('order')
    <form action="{{ route('cart.order') }}"
          method="POST"
          id="order-form">
        @csrf
        <input type="hidden"
               name='cart'
               value='{{ $cart->id }}'>
        <div class="grid-x-3">

            <div class="input-wrapper col-span-3 space-y-2 md:col-span-1">

                <x-form.group title="Выберите способ доставки:"
                              key="delivery_id">
                    <x-deliveries />
                </x-form.group>

                <x-form.group title="Выберите адрес доставки:"
                              key="address">
                    <x-addresses />
                </x-form.group>

                <x-form.group title="Адрес доставки:"
                              key="address_text">
                    <input type="text"
                           name="address_text"
                           class="input w-full p-sm"
                           placeholder="Пожалуйста укажите адрес доставки здесь">
                </x-form.group>

                <x-form.group title="Наименование организации:"
                              key="partner_text">
                    <input type="text"
                           name="partner_text"
                           class="input w-full p-sm"
                           value="{{ profile()?->partner?->name ?? '' }}"
                           placeholder="Пожалуйста укажите наименование организации здесь">
                </x-form.group>

                <x-form.group title="Дополнительный комментарий к заказу:"
                              key="comment">
                    <textarea name='comment'
                              class="input rememberable h-14 w-full border p-sm"
                              placeholder="Комментарий"></textarea>
                </x-form.group>

            </div>

            <div class="col-span-3 md:col-span-1">
                <livewire:agreements />
            </div>

            <div class="input-wrapper col-span-3 md:col-span-1">

                <div class="result-block center h-full bg-stone-lightest flex-y-2">

                    @if ($sum > $sumToPay)
                        <div class="saving">
                            <div class="">Ваша экономия: <span
                                      class="js-benefit-sum">{{ price($sum - $sumToPay) }}</span> руб.</div>

                        </div>
                    @endif

                    <div class="to-be-paid_ text-xl text-stone">
                        Итого к оплате: <span
                              class="js-sum text-3xl font-bold text-secondary">{{ price($sumToPay) }}</span>
                        руб.
                    </div>

                    {{-- <div class="submit-button">
                    <input type="hidden"
                           name="cart_id"
                           value="">
                    <button wire:click="store"
                            class=""
                            wire:loading.attr="disabled">
                        Отправить заказ
                        <span wire:loading
                              wire:target="store"
                              class="spinner ml-2"></span>
                    </button>
                </div> --}}

                    <button type="submit"
                            class="color-main hover text-lg p-md"
                            id='order-store'>Отправить заказ</button>

                    <div class="msg-error text-center">
                        <div>* Внимание!<br>На акционные товары предоплатная скидка не распространяется</div>
                        <div>Заказы на сумму менее {{ price(config('settings.min_price_to_order')) }} руб не
                            принимаем!</div>
                        <div>Заказы на сумму менее {{ price(config('settings.min_price_to_order_delivery')) }} руб
                            не доставляем!</div>
                    </div>

                </div>

            </div>
        </div>
    </form>
@endsection
