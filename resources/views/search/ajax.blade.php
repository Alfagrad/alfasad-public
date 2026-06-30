@if ($categories->count() <= 0 && $itemsInAmount->count() <= 0 && $itemsOutOfAmount->count() <= 0)
    <div class="text-center font-bold">Ничего не найдено</div>
@endif

@if ($categories->count() > 0)
    <hr>
    <div class="font-bold">Категории</div>
    @foreach ($categories ?? [] as $category)
        <a href="{{ route('catalogue.index', $category->id_1c) }}"
           class="block hover:underline"
           title="{{ $category->name }}"> {{ $category->name }}</a>
        {{-- title="{{ $category->name }}"> @highlight($category->name, $keywords)</a> --}}
    @endforeach

@endif

@if ($itemsInAmount->count() > 0)
    <hr>
    <div class="font-bold">Товары в наличии ({{ $itemsInAmountCount }})</div>
    @foreach ($itemsInAmount ?? [] as $item)
        <a href="{{ route('item.index', $item->id_1c) }}"
           class="relative block hover:underline"
           data-hover-link="{{ route('item.mini', $item->id_1c) }}"
           title="{{ $item->name }}"> {{ $item->name }}
            {{-- title="{{ $item->name }}"> @highlight($item->name, $keywords) --}}
            <div class='search-item-mini absolute left-full top-0 hidden w-max bg-white'>
            </div>
        </a>
    @endforeach
@endif

@if ($itemsOutOfAmount->count() > 0)
    <hr>
    <div class="font-bold">Товары не в наличии ({{ $itemsOutOfAmountCount }})</div>
    @foreach ($itemsOutOfAmount ?? [] as $item)
        <a href="{{ route('item.index', $item->id_1c) }}"
           class="relative block hover:underline"
           data-hover-link="{{ route('item.mini', $item->id_1c) }}"
           title="{{ $item->name }}"> {{ $item->name }}</a>
        {{-- title="{{ $item->name }}"> @highlight($item->name, $keywords)</a> --}}
    @endforeach
@endif

@if ($watchAllLink)
    <a href="{{ $watchAllLink }}"
       class="hover-opacity ml-auto mt-4 block w-fit text-main">Посмотреть все</a>
@endif
