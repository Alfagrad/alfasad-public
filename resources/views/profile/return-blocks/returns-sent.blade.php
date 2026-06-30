<div>
    @if (count($returnProducts) > 0)
        <div class="history-block overflow-auto">

            @foreach ($returnProducts as $returnProduct)
                <div x-data="{ show: false }"
                    class="">

                    <div class="history-page_order-header-line">
                        <div class="return-number"
                            title="Развернуть">
                            Заявка на возврат №{{ $returnProduct->id }}
                        </div>
                        <div class="order-date">
                            Создана {{ date('d.m.Y', strtotime($returnProduct->created_at)) }}
                        </div>
                        
                        @if(app('isManager'))
                            @php
                                $partnerName = App\Models\Partner::where('uuid', $returnProduct->uuid_partner)->first()->name ?? '';
                            @endphp
                            <span>клиент: &nbsp; {{ $partnerName }}</span>
                        @endif
                        <div class="arrow-block">
                            Статус заявки: <strong class="mr-4">{{ $returnProduct->status }}</strong>
                            <div 
                                @click="show=!show"
                                class="svg js-svg"
                                title="Развернуть">
                                @include('svg.arrow')
                            </div>
                        </div>
                    </div>

                    <div x-show="show"
                        x-cloak
                        x-transition
                        class="history-page_items-block-wrapper js-items-block">
                        @if (app('isManager'))
                            @if ($returnProduct->status === 'не обработана')
                                <livewire:return-products-confirm :returnProduct="$returnProduct" x-transition />
                            @else
                                @include('profile.return-blocks.return-request-info', ['returnProduct' => $returnProduct])
                            @endif
                        @else
                            @include('profile.return-blocks.return-request-info', ['returnProduct' => $returnProduct])
                        @endif
                    </div>

                </div>
            @endforeach

        </div>
        @include('includes.pagination.default', ['paginator' => $returnProducts])
    @endif
</div>