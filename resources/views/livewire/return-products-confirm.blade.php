<div>
    <form 
        id="return-product-form"
        class="flex-y-2 is"
        @keydown.enter.prevent
        wire:submit.prevent="store"
    >
        {{ csrf_field() }}
        <!-- Alpine блок -->
        <div x-data="{
            products: @js($returnProduct->returnSalesProducts),
            selectedSale: @entangle('selectedSale'),
            quantities: {},
            types: {},
            comment: '',
            status:{},

            init() {
                this.products.forEach(p => {
                    p.return_sale_product_amount = Math.floor(Number(p.return_sale_product_amount));
                });

                this.comment = @js($returnProduct->comment);
            },

            toNumber(value) {
                return Number(value) || 0;
            },

            updateSeletedSale() {
                this.selectedSale = this.products.map(p => ({
                    id: p.id,
                    sale_product_id: p.sale_product_id,
                    return_sale_product_amount: p.return_sale_product_amount,
                    type: this.types[p.id] ?? p.type,
                    status: p.return_sale_product_amount > 0 ? 'Обрабатывается' : 'Отклонен',
                    return_sale_id: p.return_sale_id,
                }));
            }
        }" class="w-full">
        <div class="history-page_items-block">
            <div class="items-header">
                <div class="item-return-code">
                    Код
                </div>
                <div class="item-return-name text-center">
                    Наименование
                </div>
                <div class="item-return-status text-center">
                    Тип возврата
                </div>
                <div class="item-return-status text-center">
                    Кол-во, шт.
                </div>
            </div>
    
            <template x-for="p in products" :key="p.id">
                <div class="item-lines">
                    <div class="item-return-code">
                        <div x-text="p.sale_product.item.id_1c"></div>
                    </div>
                    <div class="item-return-name">
                        <div x-text="p.sale_product.item.name ?? 'Без названия'"></div>
                    </div>
                    <div class="item-return-status">
                        <select x-model="types[p.id]" class="border p-2 rounded w-42">
                            <option :selected="p.type === 'По согласованию сторон'" value="По согласованию сторон">По согласованию сторон</option>
                            <option :selected="p.type === 'Брак'" value="Брак">Брак</option>
                            <option :selected="p.type === 'Запрет'" value="Запрет">Запрет</option>
                        </select>
                    </div>
                    <div class="item-return-status flex">
                        <button 
                            type="button"
                            :disabled="toNumber(p.return_sale_product_amount) == 0"
                            @click="p.return_sale_product_amount--"
                            class="color-breezy hover w-1/4 text-center"
                            :class="{ 'opacity-50': toNumber(p.return_sale_product_amount) === 0 }"
                            :style="toNumber(p.return_sale_product_amount) === 0 ? 'cursor: not-allowed' : 'cursor: pointer'"
                        >
                            -
                        </button>
                        <input 
                            type="number" 
                            name="quantities[p.id]" 
                            x-model.number="p.return_sale_product_amount"
                            @input="
                                if (p.return_sale_product_amount < 0) p.return_sale_product_amount = 0;
                                if (p.return_sale_product_amount > Math.ceil(p.sale_product.amount)) {
                                    p.return_sale_product_amount = Math.ceil(p.sale_product.amount);
                                }
                            " 
                            class="border p-2 rounded w-1/2 text-center" />
                        <button 
                            type="button"
                            :disabled="p.return_sale_product_amount >= Math.ceil(p.sale_product.amount)"
                            @click="p.return_sale_product_amount++"
                            class="color-breezy hover w-1/4 text-center"
                            :class="{ 'opacity-50': p.return_sale_product_amount >= Math.ceil(p.sale_product.amount) }"
                            :style="p.return_sale_product_amount >= Math.ceil(p.sale_product.amount) ? 'cursor: not-allowed' : 'cursor: pointer'"
                        >
                            +
                        </button>
                    </div>
                </div>
            </template>
            <template x-if="comment !== ''">
                <div>Комментарий к заявке: <strong x-text="comment"></strong></div >
            </template>
        </div>
        <button class="color-main hover p-md mt-3" type="submit" @click="updateSeletedSale()">Подтвердить заявку</button>
    </form>
</div>
