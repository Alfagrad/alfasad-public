@props(['header' => false, 'block' => false, 'item' => null])

@if (user()->isCan('createItem', profile()->cart->main()))

    @if ($header)
        <x-catalogue.headers.parts.cell-small></x-catalogue.headers.parts.cell-small>
    @endif

    @if (!$header && !$block)
        <div wire:click="delete('{{ $item->uuid }}')" class="table-small">
            <span
                class="w-4 h-4 border border-main rounded-full text-xl text-main rotate-45 cursor-pointer center hover:opacity-80">+</span>
        </div>
    @endif




@endif
