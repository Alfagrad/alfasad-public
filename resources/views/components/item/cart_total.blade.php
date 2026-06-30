@props(['header' => false, 'block' => false, 'cart' => null, 'itemOrder' => null])

@if (user()->isCan('view', $cart))

    @if ($header)
        <div class="table-middle">Итого</div>
    @endif

    @if (!$header && !$block)
        <div class="table-prices table-middle">
            <div>
                <div class="mobile-title">
                    итого
                </div>
                <div class="">
                    {{ $itemOrder->item_sum_price }}
                    @if ($itemOrder->is_less_min)
                        <div class="text-error-dark text-xs">Сумма менее
                            {{ price(config('settings.min_cart_to_order')) }} руб.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif

@endif
