<div>
    <form id="return-product-form" class="flex-y-2 is" wire:submit.prevent="store">
        {{ csrf_field() }}
        <!-- Alpine блок -->
        <div x-data="{
            search: '',
            products: @js($returnProducts),
            selectedSale: @entangle('selectedSale'),
            quantities: {},
            types: {},
            selectedSaleComment: @entangle('selectedSaleComment'),
            comment: '',
            status:{},
            selectedIds: [],

            init() {
                // Watchers в методе init
                this.products.forEach(p => {
                    this.quantities[p.sale_product_id] = p.count ?? 1;
                    this.types[p.sale_product_id] = 'По согласованию сторон';
                    this.status[p.sale_product_id] = 'Принят в обработку';
                    this.selectedIds.push(p.sale_product_id);
                });

                this. updateSelectedSale();
            },

            get filtered() {
                if (!this.search) return this.products;
                
                return this.products.filter(p =>
                    p.item_name?.toLowerCase().includes(this.search.toLowerCase())
                );
            },

            updateSelectedSale() {
                this.selectedSale = this.filtered.map(p => ({
                    id: p.id,
                    sale_product_id: p.sale_product_id,
                    return_sale_product_amount: this.quantities[p.sale_product_id] ?? 1,
                    type: this.types[p.sale_product_id] ?? 'По согласованию сторон',
                    status: this.status[p.sale_product_id] ?? 'Принят в обработку',

                    item_name: p.item_name,
                    id_1c: p.id_1c,
                    total_amount: p.total_amount,
                    price: p.price,
                }));

                this.selectedSaleComment = this.comment;
            }
        }" class="w-full">
            <h3 class="font-bold text-lg">Подтверждение заявки для возврата</h3>

            <template x-if="products.length != 0">
                <!-- поиск -->
                <input type="text" x-model="search" name="search-return-item" placeholder="Поиск товара по названию" class="border p-2 rounded w-1/2 mt-3 mb-4" />
    
                <!-- выбранные товары -->
            </template>
            <div id="selectedSale" class="border-t pt-3 flex flex-col gap-2">
                <template x-if="selectedIds.length > 0">
                    <p class="font-semibold">Выбранные товары для возврата:</p>
                </template>
                <div class="catalogue-header history-page_items-block flex items-center gap-3 border-b pb-2 font-semibold">
                    <div class="item-return-code">Код</div>
                    <div class="item-return-name">Название товара</div>
                    <div class="item-return-status">Причина возврата</div>
                    <div class="item-return-status">Количество товара, шт</div>
                    <div class="item-return-code">Всего отгружено, шт</div>
                    <div class="item-return-code">Удалить</div>
                </div>
                <template x-for="p in filtered" :key="p.sale_product_id">
                    <div class="history-page_items-block flex items-center gap-3">
                        <span class="item-return-code" x-text="p.id_1c ?? ''"></span>
                        <span class="item-return-name" x-text="p.item_name ?? 'Без названия'"></span>

                        <select class="item-return-status border rounded p-1" x-model="types[p.sale_product_id]" class="border p-1 w-42 rounded text-center">
                            <option value="По согласованию сторон">По согласованию сторон</option>
                            <option value="Брак">Брак</option>
                            <option value="Запрет">Запрет</option>
                        </select>
                        <div class="item-return-status">
                            <button 
                                type="button"
                                :disabled="quantities[p.sale_product_id] == 0"
                                @click="quantities[p.sale_product_id]--"
                                class="color-breezy hover w-1/4 text-center"
                                :class="{ 'opacity-50': quantities[p.sale_product_id] == 0 }"
                                :style="quantities[p.sale_product_id] == 0 ? 'cursor: not-allowed' : 'cursor: pointer'"
                            >
                                -
                            </button>
                            <input 
                                x-model.number="quantities[p.sale_product_id]" 
                                @input="
                                    let val = parseInt($event.target.value);
                                    if (isNaN(val) || val <= 0) {
                                        val = 1;
                                    }
                                    if(val > Math.ceil(p.total_amount)) {
                                        val = Math.ceil(p.total_amount);
                                    }
                                    quantities[p.sale_product_id] = val;
                                    $event.target.value = val;
                                "
                                @change="
                                    if (quantities[p.sale_product_id] < 1) {
                                        quantities[p.sale_product_id] = 1;
                                    }
                                    if (quantities[p.sale_product_id] > Math.ceil(p.total_amount)) {
                                        quantities[p.sale_product_id] = Math.ceil(p.total_amount);
                                    }
                                "
                                class="border p-1 w-1/4 rounded text-center">
                            
                            <button 
                                type="button"
                                :disabled="quantities[p.sale_product_id] >= Math.ceil(p.total_amount)"
                                @click="quantities[p.sale_product_id]++"
                                class="color-breezy hover w-1/4 text-center color-breezy hover"
                                :class="{ 'opacity-50': quantities[p.sale_product_id] >= Math.ceil(p.total_amount) }"
                                :style="quantities[p.sale_product_id] >= Math.ceil(p.total_amount) ? 'cursor: not-allowed' : 'cursor: pointer'"
                            >
                                +
                            </button>
                        </div>
                        <span class="item-return-code" x-text="Math.ceil(p.total_amount)"></span>
                        <button type="button"@click="
                            $wire.call('removeItem', p.id).then(() => {
                                $wire.$refresh();
                            });" 
                        class="center h-4 w-4 rotate-45 cursor-pointer rounded-full border border-main text-xl text-main hover:opacity-80">+</button>
                    </div>
                </template>
                
                <!-- выбранные товары для заявки на возврат -->
            </div>
            <template x-if="products.length != 0">
                <label class="flex flex-col">
                    <span class="p-1">Комментарий к заявке</span>
                    <textarea x-model="comment"
                    cols="25"
                    rows="5"
                    class="input rememberable h-14 w-full border p-sm" 
                    placeholder="Максисмум 255 симоволов"
                    :maxlength="255"
                    x-on:input="if ($event.target.value.length > 255) {
                        $event.target.value = $event.target.value.substring(0, 255);
                        comment = $event.target.value;
                    }"></textarea>
                </label>

            </template>

            <template x-if="products.length != 0">
                <button type="submit" class="color-main hover p-md mt-3" @click="updateSelectedSale()">
                    Отправить заявку
                    <x-form.preloader></x-form.preloader>
                </button>
            </template>
            
            <template x-if="products.length === 0">
                <span>Ничего не выбрано</span>
            </template>
        </div>
    </form>
</div>