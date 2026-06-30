<div>

    <div class="center flex border border-breezy">

        <div wire:click="minus"
             class="color-breezy hover w-1/4 text-center">
            -
        </div>

        <input wire:model.live="count"
               class="count w-1/2 text-center focus:outline-none"
               step="{{ $step }}">


        <div wire:click="plus"
             class="color-breezy hover w-1/4 text-center">
            +
        </div>

    </div>
    @if($step > 1)
        <div class="mt-1">
            <span class="text-main">По {{$step}} шт.</span>
        </div>
    @endif
    {{-- <div class="catalog-item-line_input-block">

        <div wire:click="minus" class="catalog-item-line_input-control minus button">
            -
        </div>

        <input wire:model.live="count" data-step="{{ $packaging = $item->packaging ?? 1 }}">

        <div wire:click="plus" class="catalog-item-line_input-control plus button  ">
            +
        </div>

    </div> --}}

    {{--    @if ($packaging > 1)--}}
    {{--        <div class="catalog-item-line_packagin-str --}}{{-- js-item-add-to-cart-package js-input-packaging plus --}}{{--"--}}
    {{--             data-block_id="{{ $packaging }}"--}}
    {{--             data-item_id="{{ $item->id }}"--}}
    {{--             title="Жми, чтобы добавить {{ $packaging }} шт.">--}}
    {{--            В упаковке {{ $packaging }} шт.--}}
    {{--        </div>--}}
    {{--    @endif--}}

</div>
