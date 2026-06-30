<div class="space-y-8 py-4">
    <div class="flex-x-4">

        <div class="space-y-2">
            <div>Серийный номер: {{ $order->item_sn }}</div>
            <div>Дата продажи: {{ $order->item_sale_date }}</div>
            <div>Неисправность: {{ $order->item_defect }}</div>
            <div>Диагностика: {{ $order->item_diagnostic }}</div>
            <div>Клиент: {{ $order->client_name }}, {{ $order->client_divhone }}</div>
            <div>Тип доставки: {{ $order->delivery->text }}</div>
            <div>Адрес: {{ $order->address }}</div>
        </div>

        <div class="jb border border-stone-light flex-y-2 p-lg-square">

            <div class="text-center font-bold">Заключение</div>

            @if (!$order->conclusion)
                <form method="post"
                      action="{{ route('conclusion.make') }}">
                    {{ csrf_field() }}
                    <input type="hidden"
                           name="order_id"
                           value="{{ $order->id }}">
                    <button class='border border-stone-light p-md hover:bg-stone-lightest'
                            type="submit">Создать</button>
                </form>
            @else
                <form method="post"
                      action="{{ route('conclusion.edit') }}">
                    {{ csrf_field() }}
                    <input type="hidden"
                           name="order_id"
                           value="{{ $order->id }}">
                    <button class='border border-stone-light p-md hover:bg-stone-lightest'
                            type="submit">Редактировать</button>
                </form>

                <form method="post"
                      action="{{ route('conclusion.download') }}">
                    {{ csrf_field() }}
                    <input type="hidden"
                           name="order_id"
                           value="{{ $order->id }}">
                    <button class='border border-stone-light p-md hover:bg-stone-lightest'
                            type="submit">Скачать</button>
                </form>
            @endif

        </div>

        <div class="jb border border-stone-light flex-y-2 p-lg-square">

            <div class="text-center font-bold">Акт</div>

            @if (!$order->act)
                <form method="post"
                      action="{{ route('act.make') }}">
                    {{ csrf_field() }}
                    <input type="hidden"
                           name="order_id"
                           value="{{ $order->id }}">
                    <button class='border border-stone-light p-md hover:bg-stone-lightest'
                            type="submit">Создать</button>
                </form>
            @else
                <form method="post"
                      action="{{ route('act.edit') }}">
                    {{ csrf_field() }}
                    <input type="hidden"
                           name="order_id"
                           value="{{ $order->id }}">
                    <button class='border border-stone-light p-md hover:bg-stone-lightest'
                            type="submit">Редактировать</button>
                </form>

                <form method="post"
                      action="{{ route('act.download') }}">
                    {{ csrf_field() }}
                    <input type="hidden"
                           name="order_id"
                           value="{{ $order->id }}">
                    <button class='border border-stone-light p-md hover:bg-stone-lightest'
                            type="submit">Скачать</button>
                </form>
            @endif

        </div>

    </div>
    {{-- <div>

    @if (is_dir(public_path() . '/storage/service-images/' . $order->id))

        <div><strong>Изображения:</strong></div>

        <div class="image-block">

            @php
                $dir_big_pic = asset('/storage/service-images/' . $order->id) . '/';
                $dir_small_pic = asset('/storage/service-images-trumbs/' . $order->id) . '/';

                for ($i = 1; $i < 5; $i++) {
                    echo "

                                                        <div class='image-block-element'>
                                                            <div class='image-block-element_image-block'>
                                                                ";

                    $file_big =
                        public_path() . '/storage/service-images/' . $order->id . '/' . $order->id . '_' . $i . '.jpg';
                    $file_sm =
                        public_path() .
                        '/storage/service-images-trumbs/' .
                        $order->id .
                        '/' .
                        $order->id .
                        '_' .
                        $i .
                        '.jpg';

                    if (file_exists($file_big) && file_exists($file_sm)) {
                        echo "
                                                                <a href='" .
                            $dir_big_pic .
                            $order->id .
                            '_' .
                            $i .
                            ".jpg' target='_blank' title='Жми, чтобы увеличить!'>
                                                                    <img src='" .
                            $dir_small_pic .
                            $order->id .
                            '_' .
                            $i .
                            ".jpg'>
                                                                </a>
                                                                    ";

                        if ($i != 1) {
                            echo "
                                                                <form method='post' action='/order/del-pic' class='del'>
                                                                    " .
                                csrf_field() .
                                "
                                                                    <input type='hidden' name='order' value='" .
                                $order->id .
                                "'>
                                                                    <input type='hidden' name='index' value='" .
                                $i .
                                "'>
                                                                    <button type='submit'>Удалить</button>
                                                                </form>
                                                                ";
                        }
                    } else {
                        echo "
                                                                Нет изображения
                                                                    ";
                    }

                    echo "
                                                            </div>
                                                            <div style='font-size:12px; line-height: 1.1;'>
                                                                Загрузите изображение (заменит текущее):<br>
                                                                <span style='font-size: 0.8em;'>
                                                                    (максимальный размер файла 10МБ, тип &laquo;.jpg&raquo;)
</span>
                                                            </div>
                                                            <form method='post' enctype='multipart/form-data' action='/order/edit-pic'>
                                                                " .
                        csrf_field() .
                        "
                                                                <input type='hidden' name='order' value='" .
                        $order->id .
                        "'>
                                                                <input type='hidden' name='index' value='" .
                        $i .
                        "'>
                                                                <div>
                                                                    <input type='file' name='image' class='js-service-pic' required>
                                                                </div>
                                                                <div>
                                                                    <button type='submit'>Загрузить</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                                ";
                }
            @endphp

        </div>

    @endif

</div> --}}

    <div class="grid grid-cols-3">
        <div class="bg-stone-lightest p-sm">Код</div>
        <div class="bg-stone-lightest p-sm">Наименование</div>
        <div class="bg-stone-lightest p-sm">Кол-во</div>
        @foreach ($order->items as $item)
            <div class="p-sm">{{ $item->id_1c }}</div>
            <div class="p-sm">{{ $item->pivot->item_name }}</div>
            <div class="p-sm">{{ $item->pivot->item_count }}</div>
        @endforeach
    </div>

    {{-- <table>
    <tbody>
        <tr class="">
            <td class="td-article">Код</td>
            <td class="td-name">Наименование</td>
            <td class="td-price"><span style="visibility: hidden;">Цена</span></td>
            <td class="td-pcs">Кол-во</td>
            <td class="td-price"><span style="visibility: hidden;">Итого</span></td>
        </tr>
        @foreach ($order->items as $item)
            <tr class="orders-history-item">
                <td class="td-article">{{ $item->id_1c }}</td>
                <td class="td-name">
                    <a href=""
                       class="name">{{ $item->pivot->item_name }}</a>
                </td>
                <td class="td-price"><span style="visibility: hidden;">{{ $item->pivot->item_price }} руб.</span></td>
                <td class="td-pcs">{{ $item->pivot->item_count }}</td>
                <td class="td-price"><span style="visibility: hidden;">{{ $item->pivot->item_sum_price }} руб.</span>
                </td>
            </tr>
        @endforeach
    </tbody>
</table> --}}
</div>
