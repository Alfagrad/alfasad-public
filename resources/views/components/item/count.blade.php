@props(['header' => false, 'block' => false, 'item' => null, 'cartId' => null])

@if (user()->isCan('createItem', profile()->cart->main()))

    @if ($header)
        <x-catalogue.headers.parts.cell-middle></x-catalogue.headers.parts.cell-middle>
    @endif

    @if (!$header && !$block)
        <div class="table-middle flex-y-2 ic catalog-item-line_input-block-wrapper_">

            @if ($item->amount->exists())
                <livewire:count :$cartId :item="profile()
                    ->cart->get($cartId ?? null)
                    ->items->get($item->uuid) ?? $item" :key="'count-' . $item->uuid . uniqid()" />
            @endif

            <div x-data="{ show: false }" class="catalog-item-line_expensive-block_">
                <div @click="$dispatch('feedback-show', {type:'{{ $feedbacks::WantCheaper }}', itemUuid:'{{ $item->uuid }}'})"
                    title="Если дорого, нажми!" class="catalog-item-line_expensive-link" data-item_id="{{ $item->id }}"
                    data-item_name="{{ $item->name }}">
                    !
                </div>
            </div>

        </div>
    @endif

    @if ($block)
        <x-item.block_around>

            <x-slot:before>Кол-во:</x-slot>

            <div>
                <livewire:count :$item />
            </div>

            <x-slot:after>шт.</x-slot>

        </x-item.block_around>
    @endif

@endif
