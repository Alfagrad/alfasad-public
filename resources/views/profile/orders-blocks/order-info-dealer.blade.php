<div class="history-page_items-block">

    <div class="items-header">
        <div class="code">
            Код
        </div>
        <div class="name">
            Наименование
        </div>
        <div class="item-price">
            Цена
        </div>
        <div class="item-count">
            Кол-во
        </div>
        <div class="item-line-price">
            Стоимость
        </div>
    </div>

    @foreach ($order->items as $item)
        <div class="item-lines">
            <div class="code">
                {{ $item->id_1c }}
            </div>
            <div class="name">
                <a href="{{ route('item.index', $item->id_1c) }}"
                   target="_blank">
                    {{ $item->pivot->item_name }}
                </a>
            </div>
            <div class="item-price">
                {{ price($item->pivot->item_price) }}
            </div>
            <div class="item-count">
                {{ $item->pivot->item_count }}
            </div>
            <div class="item-line-price">
                {{ price($item->pivot->item_sum_price) }}
            </div>
        </div>
    @endforeach

</div>
