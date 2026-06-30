@extends('layouts.wide')

@section('content')

    <div class="page grid-area-e">

        <div class="container">

            <div class="cabinet-page">

                @include('profile.menu')

                @if(app('isManager'))
                    @if(count($partners) > 0)
                        <div x-data="{ 
                            partners: @js($partners),
                            search: '',
                            selectedPartner: '',
                            selectedPartnerName: '',
                            emptyOption: {'':'Выберите клиента'},

                            init() {

                                // Следим за изменением selectedPartner и сохраняем имя
                                this.$watch('selectedPartner', (value) => {
                                    if (value && this.partners[value]) {
                                        this.selectedPartnerName = this.partners[value];
                                    } else {
                                        this.selectedPartnerName = '';
                                    }
                                });
                            },

                            get filteredPartners() {
                                if (!this.search) return Object.entries(this.partners);

                                const filtered = Object.entries(this.partners).filter(([uuid, name]) => 
                                    name.toLowerCase().includes(this.search.toLowerCase())
                                );
                                
                                if (this.selectedPartner && !filtered.find(([uuid]) => uuid === this.selectedPartner)) {
                                    filtered.unshift([this.selectedPartner, this.selectedPartnerName]);
                                }
                                
                                return filtered;
                            }
                        }">
                            <label id="select-company">
                                <input 
                                    x-model="search" 
                                    @click="search = ''" 
                                    class="border p-2 rounded w-1/4 mt-3 mb-4" 
                                    placeholder="Начните вводить имя клиента">
                                
                                <select x-model="selectedPartner" name="partner" class="border p-2 rounded w-1/4 mt-3 mb-4">
                                    <option value="" x-text="emptyOption['']"></option>
                                    <template x-for="[uuid, name] in filteredPartners" :key="uuid">
                                        <option :value="uuid" x-text="name"></option>
                                    </template>
                                </select>
                            </label>
                            <div class="text-sm text-gray-500 mt-2" x-show="selectedPartner">
                                Выбран: <span x-text="selectedPartnerName"></span>
                            </div>
                            <div class="mt-4 mb-4">
                                <a href="{{ route('profile.return-for-client') }}" 
                                    x-bind:href="selectedPartner ? '{{ route('profile.return-for-client') }}?partner=' + selectedPartner : '#'"
                                    :disabled="selectedPartnerName === ''"
                                    :class="{ 'opacity-50': selectedPartnerName === '' }" :style="selectedPartnerName === '' ? 'cursor: not-allowed' : 'cursor: pointer'"
                                    class="color-main hover w-40 p-md border border-main"
                                    >
                                    Создать заявку на возврат товара для клиента
                                </a>
                            </div>
                        </div>
                    @endif

                    @include('profile.return-blocks.returns-sent')

                @else
                <div x-data="{ open: false }" class="mt-4">
                    <button 
                        x-on:click="open = ! open" 
                        type="submit" 
                        class="color-main hover w-40 p-md border border-main">Выбрать товары для возврата</button>

                    <div x-show="open" x-transition x-cloak>
                        <livewire:return-products x-show="open" x-transition />
                    </div>
                </div>

                <div class="section-name">
                    Мои возвраты:
                </div>

                <div class="cabinet_repairs overflow-auto">
                    @if ($returnProducts != null && count($returnProducts) > 0)
                        @include('profile.return-blocks.returns-sent')
                    @else
                        <div>Возвратов нет</div>
                    @endif
                </div>
                @endif

            </div>
        </div>
    </div>
    <style>
        #select-company {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }
    </style>

@endsection

@if (session('note'))
<x-modal :show="true">
    {!! session('note') !!}
</x-modal>
@endif

@section('scripts')
