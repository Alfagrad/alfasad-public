<div>
    @if(!$loaded)
        <div class="flex justify-center py-8">
            <button wire:click="loadAnalogues" class="btn btn-primary">
                Загрузка данных 
                <x-form.preloader></x-form.preloader>
            </button>
        </div>
    @else
        @if ($itemAnalogues->count() > 0)
                <x-catalogue.items category="Аналоги"
                    :showAnalogues="false"
                    :items="$itemAnalogues" />
        @else
            <span>У товара нет аналогов </span>
        @endif
    @endif
</div>