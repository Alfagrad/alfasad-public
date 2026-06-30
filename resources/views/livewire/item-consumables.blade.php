<div>
    @if(!$loaded)
        <div class="flex justify-center py-8">
            <button wire:click="loadAnalogues" class="btn btn-primary">
                Загрузка данных 
                <x-form.preloader></x-form.preloader>
            </button>
        </div>
    @else
        @if ($itemConsumables->count() > 0)
                <x-catalogue.items category="Расходные материалы"
                    :items="$itemConsumables" />
        @else
            <span>Для товара нет расходных материалов</span>
        @endif
    @endif
</div>