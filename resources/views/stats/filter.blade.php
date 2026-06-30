<div class="filter-block js-filter">
    <div class="date-block">
        <h2 class="">Укажите диапазон дат</h2>

        <div class="flex gap-4">
            <label class="flex items-center gap-2">
                <div>С</div>
                <div class="input">
                    <input type="date" name="date_from" value="{{ now()->firstOfMonth()->format('Y-m-d') }}">
                </div>
            </label>
            <label class="flex items-center gap-2">
                <div>По</div>
                <div class="input">
                    <input type="date" name="date_to" value="{{ now()->format('Y-m-d') }}">
                </div>
            </label>
        </div>
    </div>
    <div class="categories-tree-block">
        <h2>Выберите категории</h2>

        <label class="category-line all flex items-center gap-2">
            <input type="checkbox" name="all_categories" checked>
            <div class="name">Все</div>
        </label>

        @foreach ($categories as $category)
            @include('stats.category', ['level' => 0])
        @endforeach
    </div>
    <div class="buttons-block">
        <button class="apply-filter">Применить фильтр</button>
    </div>
</div>
