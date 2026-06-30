<div>
    <div id="return-product-form" class="flex-y-2 is" wire:submit.prevent="store">
        {{ csrf_field() }}
        <!-- Alpine блок -->
        <div x-data="{
            search: '',
            page: 1,
            perPage: 15,
            products: @js($returnProducts),
            selectedSale: @entangle('selectedSale'),
            quantities: {},
            types: {},
            comments: {},
            selectedIds: [],

            init() {
                this.products.forEach(p => {
                    if (p.selected_count !== null) {
                        this.quantities[p.sale_product_id] = p.selected_count;
                    } else {
                        this.quantities[p.sale_product_id] = 0;
                    }
                });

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
        }" class="w-full">
            <h3 class="font-bold text-lg">Выберите товары для возврата</h3>
            <!-- поиск -->
            <input type="text" x-model="search" name="search-return-item" placeholder="Поиск товара по названию" class="border p-2 rounded w-1/2 mt-3 mb-4" />

            <!-- таблица -->
            <div class="overflow-x-auto border rounded overflow-auto">
                <table class="text-sm border-collapse" style="width: 100%;">
                    <thead class="bg-gray-100 border-b">
                        <tr>
                            <th class="p-2 text-left">Код товара</th>
                            <th class="p-2 text-left">Название</th>
                            <th class="p-2 text-left">Дата последней отгрузки</th>
                            <th class="p-2 text-left">Выбрать количество</th>
                            <th class="p-2 text-left">Отгружено товара.</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="p in paginated" :key="p.sale_product_id">

                            <tr class="border-b hover:bg-gray-50">
                                <td class="p-2" x-text="p.id_1c ?? ''"></td>
                                <td class="p-2" x-text="p.item_name ?? 'Без названия'"></td>
                                <td class="p-2" x-text="p.latest_sale_date ?? ''"></td>
                                <td class="p-2">
                                    <div class="flex">
                                        <button 
                                            :disabled="(quantities[p.sale_product_id] || 0) <= 0"
                                            @click="$wire.call('addReturnProduct', p.sale_product_id, quantities[p.sale_product_id] =  quantities[p.sale_product_id] - 1)"
                                            class="color-breezy hover w-1/4 text-center"
                                            :class="{ 'opacity-50': (quantities[p.sale_product_id] || 0) <= 0 }"
                                            :style="(quantities[p.sale_product_id] || 0) <= 0 ? 'cursor: not-allowed' : 'cursor: pointer'"
                                        >
                                            -
                                        </button>
    
                                        <input 
                                            @oninput="$wire.call('addReturnProduct', p.sale_product_id, quantities[p.sale_product_id])"
                                            x-model="quantities[p.sale_product_id]"
                                            @change="
                                                let value = parseInt($event.target.value) || 0;
                                                let max = Math.ceil(p.total_amount);
                                                if (value < 0) value = 0;
                                                if (value > max) value = max;
                                                quantities[p.sale_product_id] = value;
                                                if (value >= 0) {
                                                    $wire.call('addReturnProduct', p.sale_product_id, value);
                                                }
                                            "
                                            class="count w-1/4 text-center focus:outline-none">
    
                                        <button 
                                            :disabled="(quantities[p.sale_product_id] || 0) >= Math.ceil(p.total_amount)"
                                            @click="$wire.call('addReturnProduct', p.sale_product_id, quantities[p.sale_product_id] = quantities[p.sale_product_id] + 1)"
                                            class="color-breezy hover w-1/4 text-center"
                                            :class="{ 'opacity-50': (quantities[p.sale_product_id] || 0) >= Math.ceil(p.total_amount) }"
                                            :style="quantities[p.sale_product_id] >= Math.ceil(p.total_amount) ? 'cursor: not-allowed' : 'cursor: pointer'"
                                        >
                                            +
                                        </button>
                                    </div>
                                </td>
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
        </div>
    </div>
</div>
