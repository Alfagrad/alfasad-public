@props(['header' => false, 'block' => false, 'cart' => null, 'item' => null])

@if (user()->isCan('update', $cart))

    @if ($header)
        <x-catalogue.headers.parts.cell-small>
            <input wire:model.live='isCartItemsSelectedFull' type="checkbox" title="Выбрать все">
        </x-catalogue.headers.parts.cell-small>
    @endif

    @if (!$header && !$block)
        <div class="table-small">
            <input type="checkbox" wire:model.live="cartItemsSelected" value="{{ $item->uuid }}">
        </div>
    @endif

@endif
