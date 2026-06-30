@if ($items->count())
    @foreach ($items as $item)
        <div class="item-serch_result-item"
             data-uuid="{{ $item->uuid }}">{{ $item->name }}</div>
    @endforeach
@else
    <div class="item-serch_result-false">Ничего не найдено!</div>

@endif
