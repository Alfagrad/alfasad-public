<div class="history-page_items-block">

    <div class="items-header">
        <div class="item-return-code">
            Код
        </div>
        <div class="item-return-name">
            Наименование
        </div>
        <div class="item-return-status">
            Статус
        </div>
        <div class="item-count">
            Кол-во, шт.
        </div>
    </div>

    @foreach ($returnProduct->returnSalesProducts as $item)
        <div class="item-lines">
            <div class="item-return-code">
                {{ $item->saleProduct->item->id_1c }}
            </div>
            <div class="item-return-name">
                <a href="{{ route('item.index', $item->saleProduct->item->id_1c) }}"
                    target="_blank">
                    {{ $item->saleProduct->item->name }}
                </a>
            </div>
            <div class="item-return-status">
                {{ $item->status }}
            </div>
            <div class="item-count">
                {{ ceil($item->return_sale_product_amount) }}
            </div>
        </div>
    @endforeach

    @if ($returnProduct->comment)
        <div>
            Комментарий к заявке: <strong>{{ $returnProduct->comment }}</strong>
        </div>
    @endif
</div>
