<div>
    @if(!$loaded)
        <div class="flex justify-center py-8">
            <button wire:click="loadByWithProducts" class="btn btn-primary">
                Загрузка данных 
                <x-form.preloader></x-form.preloader>
            </button>
        </div>
    @else
        @if ($buyWithProducts->count() > 0)
                <x-catalogue.items category="С этим товаром покупают"
                    :items="$buyWithProducts" />
        @else
            <span>Нет подходящих товаров</span>
        @endif
    @endif
</div>