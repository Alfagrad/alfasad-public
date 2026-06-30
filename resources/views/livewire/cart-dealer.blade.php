@extends('livewire.cart')

@section('carts')
    <div class="cart-title">
        Корзина <strong>&laquo;<span>{{ $this->cart->name }}</span>&raquo;</strong>:
        <strong><span>{{ $this->items->count() }}</span></strong> позиций,
        <strong><span>{{ $this->items->sum('pivot.count') }}</span></strong>
        товаров, на сумму <strong><span>{{ price($sum = collect($itemOrders)->sum('item_sum_price')) }}</span></strong> руб.
    </div>

    <livewire:carts></livewire:carts>
@endsection

@section('tables')
    <div wire:loading
         wire:target="agreementUpdated">123</div>
    <div></div>
    <x-catalogue.cart :$cartId
                      :items="collect($itemOrders)->filter(
                          fn($itemOrder) => $itemOrder->item->whereAttribute('is_component', 1),
                      )"></x-catalogue.cart>
@endsection

@section('relocate')
    <div class="cart-total-line z-10 flex justify-between">

        <div x-data="{ open: false }"
             @mouseover="open=true"
             @mouseout="open=false">

            <div class="cart-manipulate-block">

                <div class="title-block">
                    <div class="title">Переместить/копировать товары...</div>
                    <div class="arrow">
                        @include('svg.phones_arrow_ico')
                    </div>
                </div>

                <div x-show="open"
                     x-cloak
                     x-transition
                     class="drop-down-block">

                    <x-cart.relocate title="Перенести в:"
                                     :carts="profile()->carts"
                                     :$cartId
                                     method="moveTo"></x-cart.relocate>
                    <x-cart.relocate title="Копировать в:"
                                     :carts="profile()->carts"
                                     :$cartId
                                     method="copyTo"></x-cart.relocate>

                    <div class="relocate-block">
                        <div class="relocate-links-block">
                            <div wire:click="delete()"
                                 class="relocate-link">
                                Удалить выбранное из корзины
                            </div>
                        </div>
                    </div>

                    @if ($cartId != profile()->cart->main()->id)
                        <div class="relocate-block">
                            <div class="relocate-links-block">
                                <div wire:click="swap"
                                     class="relocate-link">
                                    Поменять местами с Основной корзиной
                                </div>
                            </div>
                        </div>
                    @endif

                </div>

            </div>

        </div>

        <div class="result-info-block">
            <div>Итого:</div>
            {{-- <div><span class="">{{ $this->items->first()->cart_price }}</span> кг</div> --}}
            <div><span class="">{{ $this->items->sum->cart_sum_weight }}</span> кг</div>
            <div><span class="">{{ price(collect($itemOrders)->sum('item_sum_price')) }}</span> руб.</div>
        </div>

    </div>
@endsection

@section('order')
    <div class="input-wrapper space-y-2">

        <x-form.group title="Выберите способ доставки:"
                      key="form.deliveryId">
            @foreach ($this->deliveries as $delivery)
                <div class="input-element">

                    <label>
                        <input type="radio"
                               wire:model="form.deliveryId"
                               value="{{ $delivery->id }}"
                               required>
                        {{ $delivery->text }}
                    </label>
                </div>
            @endforeach
        </x-form.group>

        {{-- <div class="input-block p-sm-square h-max @error('form.deliveryId') bordered-error @enderror">

            <div class="title text-main">Выберите способ доставки:</div>

            @foreach ($this->deliveries as $delivery)
                <div class="input-element">

                    <label>
                        <input type="radio" wire:model="form.deliveryId" value="{{ $delivery->id }}" required>
                        {{ $delivery->text }}
                    </label>
                </div>
            @endforeach



            @error('form.deliveryId')
                <div class="msg-error">{{ $message }}</div>
            @enderror

        </div> --}}

        @if ($this->addresses->count() > 0)
            <x-form.group title="Выберите адрес доставки:"
                          key="form.address">
                @foreach ($this->addresses as $address)
                    @if (empty($address))
                        @continue
                    @endif

                    <div class="input-element">
                        <label>
                            <input type="radio"
                                   name="delivery_address"
                                   wire:change="updateAddressText('{{ $address }}')"
                                   value="{{ $address }}"
                                   required>
                            {{ $address }}
                        </label>
                    </div>
                @endforeach
            </x-form.group>
        @endif

        {{-- @if ($this->addresses->count() > 0)
            <div class="input-block p-sm-square">

                <div class="title text-main">Выберите адрес доставки:</div>

                @foreach ($this->addresses as $address)
                    @if (empty($address))
                        @continue
                    @endif

                    <div class="input-element">

                        <label>


                            <input type="radio" name="delivery_address" wire:model="form.address"
                                value="{{ $address }}" required>
                            {{ $address }}

                        </label>

                    </div>
                @endforeach

            </div>
            @error('form.address')
                <div class="msg-error">{{ $message }}</div>
            @enderror
        @endif --}}

        <x-form.group title="Адрес доставки:"
                      key="form.addressText"
                      required>
            <input type="text"
                   wire:model.defer="form.addressText"
                   class="input w-full p-sm"
                   placeholder="Пожалуйста укажите адрес доставки здесь">
        </x-form.group>

        {{-- <div class="p-sm-square @error('form.addressText') bordered-error @enderror">
            <x-form.input title='Адрес доставки' model='form.addressText' required="true" class="p-sm"
                placeholder="Пожалуйста укажите адрес доставки здесь"></x-form.input>
        </div> --}}

        <x-form.group title="Наименование организации:"
                      key="form.partnerText"
                      required>
            <input type="text"
                   wire:model.defer="form.partnerText"
                   class="input w-full p-sm"
                   placeholder="Пожалуйста укажите наименование организации здесь">
        </x-form.group>

        {{-- <div class="p-sm-square @error('form.partnerText') bordered-error @enderror">
            <x-form.input title='Наименование организации' model='form.partnerText' required="true" class="p-sm"
                placeholder="Пожалуйста укажите наименование организации здесь"></x-form.input>
        </div> --}}

        <x-form.group title="Дополнительный комментарий к заказу:"
                      key="form.comment">
            <textarea wire:model='form.comment'
                      class="h-14 border p-sm"
                      placeholder="Комментарий"></textarea>
        </x-form.group>

        {{-- <div class="delivery-comment p-sm-square">

            <div class="title">Дополнительный комментарий к заказу:</div>

            <textarea wire:model='form.comment' class="border p-sm h-14" placeholder="Комментарий"></textarea>

            @error('form.comment')
                <div class="msg-error">{{ $message }}</div>
            @enderror

        </div> --}}

    </div>
    <livewire:agreements />
    {{-- <div class="input-wrapper p-sm-square space-y-2 h-max @error('form.agreementUuid') bordered-error @enderror">

        <div class="input-block">

            <div class="title">Выберите соглашение:</div>

            @foreach ($this->agreements as $agreement)
                <div class="input-element ">
                    <label>
                        <input type="radio" name="calc_type"
                            wire:click="$set('form.agreementUuid', '{{ $agreement->uuid }}')" required>
                        {{ $agreement->name }}
                        @if ($agreement->formula)
                            ({{ $agreement->formula > 0 ? '+' : 'до ' }} {{ $agreement->formula }} %)
                        @endif
                    </label>
                </div>
            @endforeach

        </div>

        @error('form.agreementUuid')
            <div class="msg-error">{{ $message }}</div>
        @enderror

    </div> --}}
    <div class="input-wrapper">

        <div class="result-block">

            @if ($this->sum > $this->sumToPay)
                <div class="saving">
                    <div class="">Ваша экономия: <span>{{ price($this->sum - $this->sumToPay) }}</span> руб.</div>

                </div>
            @endif

            <div class="to-be-paid">
                Итого к оплате: <span class="">{{ price($this->sumToPay) }}</span> руб.
            </div>

            <div class="submit-button">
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
            </div>

            <div class="note">
                <div>* Внимание!<br>На акционные товары предоплатная скидка не распространяется</div>
                <div>Заказы на сумму менее {{ price(config('settings.min_price_to_order')) }} руб не
                    принимаем!</div>
                <div>Заказы на сумму менее {{ price(config('settings.min_price_to_order_delivery')) }} руб
                    не доставляем!</div>
            </div>

        </div>

    </div>
@endsection
