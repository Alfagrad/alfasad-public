<div>
    <div class="flex justify-center">
        <div wire:loading>
            Загрузка данных
            <x-form.preloader></x-form.preloader>
        </div>
    </div>

    <div wire:loading.remove>
        @if ($item && $item->schemes?->count() > 0)
            @include('item.spares', ['schemes' => $schemes])
        @else
            <div class="flex justify-center py-8">Для данного товара нет схем запчастей</div>
        @endif
    </div>
</div>