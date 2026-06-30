<div>
    <form id="return-product-form" class="flex-y-2 is" wire:submit.prevent="store">
        {{ csrf_field() }}
        <!-- Alpine блок -->
        <div x-data="{
            search: '',
            page: 1,
            perPage: 15,
            products: @js($returnProducts),
            selectedSale: @entangle('selectedSale'),
            selectedSaleComment: @entangle('selectedSaleComment'),
            quantities: {},
            types: {},
            comment: '',
            status:{},
            selectedIds: [],

            init() {
                // Watchers в методе init
                this.$watch('quantities', () => this.updateSelectedSale(), { deep: true });
                this.$watch('types', () => this.updateSelectedSale(), { deep: true });
                this.$watch('status', () => this.updateSelectedSale(), { deep: true });
                this.$watch('selectedIds', () => this.updateSelectedSale());

                this.$watch('search', () => {
                    this.page = 1;
                });
            },

            get filtered() {
                if (!this.search) return this.products;
                
                return this.products.filter(p =>
                    p.item_name?.toLowerCase().includes(this.search.toLowerCase())
                );
            },
            get paginated() {
                const start = (this.page - 1) * this.perPage;
                return this.filtered.slice(start, start + this.perPage);
            },
            get pageCount() {
                return Math.ceil(this.filtered.length / this.perPage);
            },
            toggleSelection(id) {
                if (this.selectedIds.includes(id)) {
                    this.selectedIds = this.selectedIds.filter(x => x !== id);
                    delete this.quantities[id];
                    delete this.types[id];
                    delete this.status[id];
                } else {
                    this.selectedIds.push(id);
                    this.quantities[id] = 1;
                    this.types[id] = 'По согласованию сторон';
                    this.status[id] = 'Обрабатывается';
                }
                this.updateSelectedSale();
            },
            updateSelectedSale() {
                this.selectedSale = this.selectedIds.map(id => ({ 
                    sale_product_id: id,
                    return_sale_product_amount: this.quantities[id],
                    type: this.types[id],
                    status: this.status[id],
                }));

                this.selectedSaleComment = this.comment;
            }
        }" class="w-full">
            <h3 class="font-bold text-lg">Выберите товары для возврата от клиента {{ $clientName }}</h3>
            <!-- поиск -->
            <input type="text" x-model="search" name="search-return-item" placeholder="Поиск товара по названию" class="border p-2 rounded w-1/2 mt-3 mb-4" />

            <!-- таблица -->
            <div class="overflow-x-auto border rounded overflow-auto">
                <table class="text-sm border-collapse" style="width: 100%;">
                    <thead class="bg-gray-100 border-b">
                        <tr>
                            <th class="p-2 text-left">Выбрать</th>
                            <th class="p-2 text-left">Код товара</th>
                            <th class="p-2 text-left">Название</th>
                            <th class="p-2 text-left">Дата последней отгрузки</th>
                            <th class="p-2 text-left">Отгружено товара.</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="p in paginated" :key="p.sale_product_id">

                            <tr class="border-b hover:bg-gray-50">
                                <td class="p-2 text-center">
                                    <input type="checkbox" :checked="selectedIds.includes(p.sale_product_id)" @change="toggleSelection(p.sale_product_id)" class="cursor-pointer">
                                </td>
                                <td class="p-2" x-text="p.id_1c ?? ''"></td>
                                <td class="p-2" x-text="p.item_name ?? 'Без названия'"></td>
                                <td class="p-2" x-text="p.latest_sale_date ?? ''"></td>
                                <td class="p-2" x-text="Math.ceil(p.total_amount) + ' шт.'"></td>
                            </tr>
                        </template>
                        <template x-if="paginated.length === 0">
                            <tr>
                                <td colspan="4" class="text-center p-4 text-gray-500">Товары не найдены</td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>

            <!-- пагинация -->
            <div class="flex justify-between items-center mt-3 mb-4">
                <button type="button" @click="if(page > 1) page--" class="border px-3 py-1 rounded hover:bg-gray-100" :disabled="page <= 1">
                    ← Назад
                </button>
                <span x-text="`Страница ${page} из ${pageCount}`"></span>
                <button type="button" @click="if(page < pageCount) page++" class="border px-3 py-1 rounded hover:bg-gray-100" :disabled="page >= pageCount">
                    Вперёд →
                </button>
            </div>

            <!-- выбранные товары -->
            <div id="selectedSale" class="border-t pt-3 flex flex-col gap-2">
                <template x-if="selectedIds.length > 0">
                    <p class="font-semibold">Выбранные товары для возврата:</p>
                </template>
                <template x-for="id in selectedIds" :key="id">
                    <div class="flex items-center gap-3 border-b pb-2">
                        <span class="flex-1" x-text="products.find(p => p.sale_product_id === id)?.item_name ?? 'Без названия'"></span>

                        <select x-model="types[id]" class="border p-1 w-42 rounded text-center">
                            <option value="По согласованию сторон">По согласованию сторон</option>
                            <option value="Брак">Брак</option>
                            <option value="Запрет">Запрет</option>
                        </select>
                        <input 
                            type="number" 
                            min="1" 
                            x-model.number="quantities[id]" 
                            :max="Math.ceil(products.find(p => p.sale_product_id === id)?.total_amount)" 
                            class="border p-1 w-20 rounded text-center">
                        <button type="button" @click="toggleSelection(id)" class="text-red-500 hover:text-red-700 font-bold">✕</button>
                    </div>
                </template>
                <label class="flex flex-col">
                    <span>Комментарий к заявке</span>
                    <textarea x-model="comment" cols="25" rows="5" class="input rememberable h-14 w-full border p-sm" placeholder="Максисмум 255 симоволов"
                        :maxlength="255"
                        x-on:input="if ($event.target.value.length > 255) {
                            $event.target.value = $event.target.value.substring(0, 255);
                            comment = $event.target.value;
                        }"></textarea>
                </label>
            </div>

            <button 
                @click="updateSelectedSale()" 
                type="submit" class="color-main hover p-md mt-3"
                :class="{ 'opacity-50': selectedIds.length === 0 }"
                :style="selectedIds.length === 0 ? 'cursor: not-allowed' : 'cursor: pointer'"
                :disabled="selectedIds.length === 0">Отправить заявку
                <x-form.preloader></x-form.preloader>
            </button>
        </div>
    </form>
</div>