@props(['header' => false, 'block' => false, 'item' => null])

@if (user()->isCan('createItem', profile()->cart->main()))

    @if ($header)
        <x-catalogue.headers.parts.cell-middle></x-catalogue.headers.parts.cell-middle>
    @endif

    @if (!$header)
        <div class="table-middle catalog-item-line_availability-block">
            <div class="{{ $item->amount->styles() }} ic flex-y"
                 title="{{ $item->amount->title() }}">
                <span>
                    @if ($item->logisticStage() !== null)
                        @can('viewAmount', $item)
                            <span class="in_stock_">{{ $item->amount->title() }}</span>
                            {{ $item->amount->exists() ? $item->amount . ' ' . $item->amount->unit : $item->logisticStage() }}
                        @endcan
                        @cannot('viewAmount', $item)
                            <span class="in_stock_">{{ $item->amount->title() }}</span>
                            <strong>{{ $item->amount->exists() ? $item->amount . ' ' . $item->amount->unit : $item->expected_date }}</strong>
                        @endcannot
                    @else
                        <span class="in_stock_">{{ $item->amount->title() }}</span>
                        <strong>{{ $item->amount->exists() ? $item->amount . ' ' . $item->amount->unit : $item->expected_date }}</strong>
                    @endif
                </span>
            </div>
        </div>
    @endif
@endif
