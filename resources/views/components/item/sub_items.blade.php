@props(['items' => []])

<ul>
    @foreach ($items as $item)
        <li class="list-disc">
            <a class="text-xxs"
               href="{{ route('item.index', $item->id_1c) }}"
               target="_blank">
                {{ $item->name }}
                @if (user()->isCan('createItem', profile()->cart->main()))
                    <span @class([
                        'js-sub-item-price ml-2 text-red-600',
                        'hidden' => !$cols['opt'],
                    ])>
                        {{ $item->price->opt() }} руб.
                    </span>
                @endif
            </a>
        </li>
    @endforeach
</ul>
