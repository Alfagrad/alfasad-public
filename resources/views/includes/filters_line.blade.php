<div class="catalog-page_catalog-lines-filters w-full py-4">

    <div class="jb ic _catalog-lines-section_filters-wrapper w-full flex-y-2 md:flex-row md:space-y-0 md:flex-x-2">

        <div class="products__filters">

            <div class="ic catalog-lines-section_word-filter-block js-filter-block grow flex-x-2">

                <div class="color-stone hover center catalog-lines-section_toggler_ js-all-catalog-toggler h-4 w-4"
                     {{-- <div class="color-stone hover center catalog-lines-section_toggler_ js-all-catalog-toggler {{ request()->path() == 'catalogue/liquidation' ? 'toggled' : '' }} h-4 w-4" --}}
                     title="Скрыть-показать товары ВСЕХ категорий">
                    -
                    {{-- {{ request()->path() == 'catalogue/liquidation' ? '+' : '-' }} --}}
                </div>

                <div class="_catalog-lines-section_word-filter-input js-word-filter-input relative w-full">
                    <input type="text"
                           id="filter-name"
                           name="name"
                           class="w-full border border-stone-light p-md"
                           onfocus="this.removeAttribute('readonly');"
                           autocomplete="off"
                           placeholder="Фильтр по наименованию">
                    {{-- <input type="text"
                           name="filter_word"
                           class="js-word-filter w-full border border-stone-light p-md"
                           onfocus="this.removeAttribute('readonly');"
                           autocomplete="off"
                           placeholder="Фильтр по наименованию"> --}}
                </div>

            </div>

            <div class="flex-none flex-x-2">

                @if (profile()->role->isClient())

                    @if (false)
                        <div class="catalog-lines-section_item-filter-block js-filter-block">

                            <div class="catalog-lines-section_item-filter-button js-item-filter-button">
                                <x-catalogue.filters.dropdown ico='item-filters'>По
                                    товару</x-catalogue.filters.dropdown>
                            </div>

                            <div class="catalog-lines-section_item-filter-togglers-block js-item-filter-togglers">

                                <div class="catalog-lines-section_item-filter-togglers">

                                    <x-catalogue.filters.checkbox
                                                                  class='js-all-button active'>Все</x-catalogue.filters.checkbox>

                                    @if (Route::current()->getName() != 'newNewItems' && Route::current()->getName() != 'newAllActions')
                                        <x-catalogue.filters.checkbox
                                                                      class='js-archive-button'>+Архив</x-catalogue.filters.checkbox>
                                    @endif

                                </div>

                                <div class="catalog-lines-section_item-filter-togglers">

                                    @if (Route::current()->getName() != 'newNewItems')
                                        <x-catalogue.filters.checkbox
                                                                      class='js-new-button'>Новинки</x-catalogue.filters.checkbox>
                                    @endif

                                    @if (Route::current()->getName() != 'newAllActions')
                                        <x-catalogue.filters.checkbox
                                                                      class='js-action-button'>Акции</x-catalogue.filters.checkbox>
                                    @endif

                                </div>

                                @if (Route::current()->getName() != 'newNewItems' && Route::current()->getName() != 'newAllActions')
                                    <div class="catalog-lines-section_item-filter-togglers">
                                        <x-catalogue.filters.checkbox class='js-in-price-button'>В
                                            наличии</x-catalogue.filters.checkbox>
                                        <x-catalogue.filters.checkbox class='js-in-way-button'>В
                                            пути</x-catalogue.filters.checkbox>

                                        {{-- <div class="catalog-lines-section_item-filter-toggler-element js-reserve-button">
                                <div class="checkbox">
                                    <span>
                                        @include('svg.galochka_ico')
                                    </span>
                                </div>
                                <div class="title">В резерве</div>
                            </div> --}}

                                    </div>
                                @endif

                            </div>

                        </div>
                    @endif

                    <div class="catalog-lines-section_view-price-block js-filter-block">

                        <div class="catalog-lines-section_view-price-button js-view-price-button">
                            <x-catalogue.filters.dropdown ico='price_togglers'>Цены</x-catalogue.filters.dropdown>
                        </div>

                        <div class="catalog-lines-section_view-price-togglers js-view-price-togglers">
                            <x-catalogue.filters.checkbox
                                                          class='js-opt-button {{ $button_opt_class }}'>ОПТ</x-catalogue.filters.checkbox>
                            <x-catalogue.filters.checkbox
                                                          class='js-purcent-button {{ $button_purcent_class }}'>%</x-catalogue.filters.checkbox>
                            <x-catalogue.filters.checkbox
                                                          class='js-mr-button {{ $button_mr_class }}'>МРЦ</x-catalogue.filters.checkbox>
                        </div>

                    </div>

                    <div class="catalog-lines-section_item-sort-block js-filter-block">

                        <div class="catalog-lines-section_item-sort-button js-item-sort-button">
                            <x-catalogue.filters.dropdown ico='sort'>Сортировка</x-catalogue.filters.dropdown>
                        </div>

                        <div class="catalog-lines-section_item-sort-togglers js-item-sort-togglers">
                            <x-catalogue.filters.checkbox @class([
                                'js-sort-availability',
                                'active' => in_array(request()->get('sort', ''), ['', 'availability-desc']),
                            ])>По
                                доступности</x-catalogue.filters.checkbox>
                            <x-catalogue.filters.checkbox @class([
                                'js-a-z',
                                'active' => request()->get('sort', '') == 'name-asc',
                            ])>По
                                алфавиту</x-catalogue.filters.checkbox>
                            <x-catalogue.filters.checkbox
                                                          @class([
                                                              'js-price-a-z',
                                                              'active' => request()->get('sort', '') == 'price-asc',
                                                          ])>Дешевые</x-catalogue.filters.checkbox>
                            <x-catalogue.filters.checkbox
                                                          @class([
                                                              'js-price-z-a',
                                                              'active' => request()->get('sort', '') == 'price-desc',
                                                          ])>Дорогие</x-catalogue.filters.checkbox>
                        </div>

                    </div>

                    <x-profile.price-segment-btn />

                @endif

                <button id="agreements-modal-trigger"
                        class="modal-trigger color-main hover p-sm">
                    {{ profile()->agreement?->full_name ?? 'Выберите соглашение' }}
                </button>

            </div>

        </div>

        @guest
            <div class="relative animate-wiggle pr-0 lg:pl-4">
                <a href="{{ route('register.index') }}"
                   class="color-main hover block text-center p-sm">Пожалуйста
                    зарегистрируйтесь
                    чтобы увидеть
                    оптовые цены</a>
            </div>
        @endguest

    </div>

</div>

@policy('update', user())
    <x-modal.modal trigger="agreements-modal-trigger">
        <livewire:agreements />
    </x-modal.modal>
@endpolicy
