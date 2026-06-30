@props(['item'])

<div {{ $attributes->merge(['class' => 'item-page_right-block']) }}>

    <div class="item-page_price-block price-types-togglable-block js-price-block space-y-4">

        <x-item.buy_block :$item></x-item.buy_block>

        @if (profile()->isDealer())
            <div @click="$dispatch('feedback-show', {type:'{{ $feedbacks::Dumping }}', itemUuid:'{{ $item->uuid }}', subtitle:'{{ $item->name }}'})"
                 class="link-line">
                Пожаловаться на демпинг
            </div>

            <br>

            <div @click="$dispatch('feedback-show', {type:'{{ $feedbacks::WantCheaper }}', itemUuid:'{{ $item->uuid }}', subtitle:'{{ $item->name }}'})"
                 class="link-line last">
                Хочу дешевле
            </div>
        @endif

        @if ($item->schemes->count() > 0)
            <div class="spares-link"
                 id="js-spares">
                <a @click="tab='item-spares'"
                   href="#item-spares"
                   class="button-name button flex-x-2">
                    <span class="svg">
                        @include('svg.gear_ico')
                    </span>
                    <span>
                        Запчасти
                    </span>
                </a>
            </div>
        @endif
        <x-item.media :$item />

    </div>

    @policy('competitor', user())
        @if ($item->competitors->count() > 0)
            <x-item.competitors :competitors="$item->competitors" />
        @endif
    @endpolicy

    @if ($item->equipment != '')
        <div class="item-page_equipment-block">
            <div class="header">
                Комплектация
            </div>
            <div class="text">
                {!! $item->equipment !!}
            </div>
        </div>
    @endif
</div>
