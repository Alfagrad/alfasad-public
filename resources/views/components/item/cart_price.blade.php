@props(['header' => false, 'block' => false, 'cart' => null, 'itemOrder' => null])

@if (user()->isCan('view', $cart))

    @if ($header)
        <div class="table-middle">Скидка / Надбавка</div>
        <div class="table-middle">Цена рассчетная</div>
    @endif

    @if (!$header && !$block)
        <div class="table-prices table-middle _purcent">
            <div>
                <div class="mobile-title">
                    скидка
                </div>
                <span class="">{{ $itemOrder->discount ?? 0 }}</span>%
            </div>
        </div>

        <div class="table-prices table-middle calculated-price">
            <div>
                <div class="mobile-title">
                    цена расч
                </div>
                <div class="">{{ $itemOrder->item_price }}</div>
            </div>
        </div>
    @endif

@endif
