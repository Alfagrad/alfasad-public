@props(['item'])

<div class="item-page_thumb-images_ center mt-5 flex flex-wrap justify-center">

    @if ($item->video)
        <x-item.video :item="$item"></x-item.video>
    @endif

    @foreach ($item->guides ?? [] as $guide)
        @php $add = "" @endphp

        @if ($item->guides->count() > 1)
            @php $add = " ".$loop->iteration @endphp
        @endif

        <a href="{{ asset('storage/ut_1c8/item-guides/' . $item->id_1c . '/' . $guide->file) }}"
           class="item-page_thumb-element"
           target="_blank"
           title="скачать инструкцию по эксплуатации">
            <img src="{{ asset('assets/img/doc.png') }}">
            <div>Инструкция{{ $add }}</div>
        </a>
    @endforeach

    <a href="{{ route('pricetag.create', [$item->id_1c]) }}"
       class="item-page_thumb-element pricetag"
       target="_blank"
       title="Подготовить и скачать ценник">
        <img src="{{ asset('assets/img/pr_tag.png') }}">
        <div>Ценник</div>
    </a>

</div>
