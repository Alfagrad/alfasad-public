<div x-data="{ 'show': false }" class="catalog-item-line_cheep-items-block_ space-y-1 mt-2">

    <div class="catalog-item-line_cheep-items-head_ font-bold">
        Уцененные товары (торг):
    </div>

    @foreach ($item->cheaps as $cheap)
        <div class="pl-4" x-show="show || {{ $loop->iteration <= 2 ? 'true' : 'false' }}" x-cloak>
            <a class="text-xxs " href="{{ route('item.index', $cheap->id_1c) }}" target="_blank">
                {{ $cheap->name }}
                <span class="text-red-600 ml-2 js-cheep-price">
                    {{ nds($cheap->price->opt()->rub())->__invoke() }} руб.
                </span>
            </a>
        </div>
    @endforeach

    @if ($item->cheaps()->count() > 2)
        <div @click="show=true" x-show="!show" class="cursor-pointer font-bold flex-x-2">
            <span>Показать еще {{ $item->cheaps()->count() - 2 }}</span>
            <img src="{{ asset('assets/img/toggler_arrow.png') }}" class="object-none">
        </div>

        <div @click="show=false" x-show="show" x-cloak class="cursor-pointer font-bold flex-x-2">
            <span>Скрыть</span>
            <img src="{{ asset('assets/img/toggler_arrow.png') }}" class="object-none rotate-180">
        </div>
    @endif

</div>
