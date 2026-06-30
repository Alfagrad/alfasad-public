@extends('cart.index')

@section('items')
    <x-catalogue.cart title="Услуги"
                      :$cartId
                      :items="$itemOrders->works()"></x-catalogue.cart>

    <x-catalogue.cart title="Запчасти"
                      :$cartId
                      :items="$itemOrders->spares()"></x-catalogue.cart>

    <x-catalogue.cart title="Расходные материалы"
                      :$cartId
                      :items="$itemOrders->products()"></x-catalogue.cart>
@endsection

@section('order')
    <form action="{{ route('cart.order') }}"
          method="POST"
          id="order-form"
          class="mt-8 space-y-4"
          enctype="multipart/form-data">

        @csrf

        <input type="hidden"
               name='cart'
               value='{{ $cart->id }}'>

        <div class="flex grid-x-3">
            <div class="flex flex-col space-y-2">
                <label class="flex flex-col">
                    Фамилия, Имя, Отчество клиента *:
                    <input name="client_name"
                           type="text"
                           class="mt-2 border p-2"
                           placeholder="Иванов Иван Иванович"
                           value="{{ old('client_name') }}">
                    @error('name')
                        <span class="msg-error">{{ $message }}</span>
                    @enderror
                </label>
                <label class="flex flex-col">
                    Телефон(ы) клиента *:
                    <input name="client_phone"
                           type="text"
                           class="mt-2 border p-2"
                           placeholder="+375 29 654 32 10"
                           value="{{ old('client_phone') }}">
                    @error('phone')
                        <span class="msg-error">{{ $message }}</span>
                    @enderror
                </label>
                <label class="relative flex flex-col">
                    Изделие *: (Начните вводить название, затем выберите из списка)
                    <input name="item_name"
                           type="text"
                           class="mt-2 border p-2"
                           id="js-item-search"
                           placeholder="Начните вводить название"
                           value="{{ old('item_name') }}">
                    @error('item_name')
                        <span class="msg-error">{{ $message }}</span>
                    @enderror
                    <input name="item_uuid"
                           type="hidden"
                           id="item_uuid">
                    @error('item_uuid')
                        <span class="msg-error">Выберите изделие при вводе его названия из списка</span>
                    @enderror
                    <div class="item-serch_result-block absolute top-20 max-h-96 space-y-2 overflow-auto border border-gray-400 bg-white p-2"
                         style="display: none;"></div>
                </label>
                <label class="flex flex-col">
                    Серийный номер изделия *:
                    <input name="item_sn"
                           type="text"
                           class="mt-2 border p-2"
                           placeholder="sn12345abc6789"
                           value="{{ old('item_sn') }}">
                    @error('item_sn')
                        <span class="msg-error">{{ $message }}</span>
                    @enderror
                </label>
                <label class="flex flex-col">
                    Дата продажи *:
                    <input name="item_sale_date"
                           type="date"
                           class="mt-2 border p-2"
                           placeholder="ДД.ММ.ГГГГ"
                           value="{{ old('item_sale_date') }}">
                    @error('item_sale_date')
                        <span class="msg-error">{{ $message }}</span>
                    @enderror
                </label>
                <label class="flex flex-col">
                    Неисправность *:
                    <textarea name="item_defect"
                              type="text"
                              class="mt-2 border p-2"
                              placeholder="Не работает"
                              value="{{ old('item_defect') }}"></textarea>
                    @error('item_defect')
                        <span class="msg-error">{{ $message }}</span>
                    @enderror
                </label>
                <label class="flex flex-col">
                    Результат диагностики *:
                    <textarea name="item_diagnostic"
                              type="text"
                              class="mt-2 border p-2"
                              placeholder="Замена подшипника"
                              value="{{ old('item_diagnostic') }}"></textarea>
                    @error('item_diagnostic')
                        <span class="msg-error">{{ $message }}</span>
                    @enderror
                </label>
            </div>

            <div class="flex flex-col space-y-2">
                <p>
                    Загрузите изображения (от 1 до 5):<br>
                    <span style="font-size: 0.75em;">(максимальный размер файла 10МБ, тип &laquo;.jpg&raquo;)</span>
                </p>
                <input type="file"
                       name="photos[]"
                       multiple
                       accept="image/*"
                       max='5'>
            </div>

            <div class="flex flex-col space-y-2">
                <label class="flex flex-col">
                    Дополнительный комментарий к заказу
                    <textarea name="comment"
                              class="mt-2 border p-2"
                              value="{{ old('comment') }}"></textarea>
                </label>

                <label class="flex flex-col">
                    Способ доставки
                    <x-deliveries />
                </label>

            </div>
        </div>

        <input type="submit"
               class="button _red m-auto bg-main px-8 py-4 text-white hover:cursor-pointer"
               value="Отправить заказ">
    </form>

@endsection

@vite(['resources/js/cart_item_search.js'])
