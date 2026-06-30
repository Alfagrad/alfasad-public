@props(['sparePartsNomenclatureTypes', 'sparePartsProductTypes', 'sparePartsSchemes' => false])

<div>
    <div class="main-block__left-block catalogue-btn">
        <a href="{{ route('catalogue.spare-parts') }}"
            @class(['catalogue-btn__link'])
            title="запчасти">
            <span>ЗАПЧАСТИ</span>
        </a>
        <a href="{{ route('catalogue.spare-parts-schemes') }}"
            @class(['catalogue-btn__link'])
            title="запчасти">
            <span>СХЕМЫ ЗАПЧАСТЕЙ</span>
        </a>
    </div>

    <ul x-data="{ activeNomenclatureType: null, activeProductType: null, activeProductModel: null }" class="hidden lg:block spare__aside-nomenclature-types custom-scrollbar">
        @if (!$sparePartsSchemes)        
            @foreach ($sparePartsNomenclatureTypes as $key => $sparePartsNomenclatureType)
                <li class="spare__aside-nomenclature-type-item">
                    <span 
                        x-on:click="activeNomenclatureType = (activeNomenclatureType === '{{ $key }}' ? null : '{{ $key }}'); activeProductType = null;"  
                        data-nomenclature-type="{{ $key }}"
                        class="spare__aside-nomenclature-type">
                        {{ $sparePartsNomenclatureType }}
                    </span>

                    @foreach ($sparePartsProductTypes as $nomenclatureType => $sparePartsProductType)             
                        @if ($key == $sparePartsProductType['nomenclature_type_uuid'])
                            <div>
                                @foreach ($sparePartsProductType['products'] as $key2 => $mainProductType)
                                    <div 
                                        x-cloak 
                                        x-show="activeNomenclatureType === '{{ $key }}'">
                                        <div 
                                            class="spare__aside-product-type"
                                            :class="{ 'active': activeProductType === '{{ $mainProductType['main_product_type'] }}' }"
                                            data-main-product-type="{{ $mainProductType['main_product_type'] }}"
                                            x-on:click="activeProductType = (activeProductType === '{{ $mainProductType['main_product_type'] }}' ? null : '{{ $mainProductType['main_product_type'] }}')">
                                            - {{ $mainProductType['main_product_type'] }}
                                        </div>
                                        @foreach ($mainProductType['main_product_models'] as $key3 => $mainProductModel)
                                            <div 
                                                x-cloak
                                                x-on:click="activeProductModel = (activeProductModel === '{{ $mainProductModel }}' ? null : '{{ $mainProductModel }}')"Ц
                                                x-show="activeProductType === '{{ $mainProductType['main_product_type'] }}'"
                                                data-main-product-model="{{ $mainProductModel }}"
                                                class="spare__aside-product-model">
                                                    -- {{ $mainProductModel }}
                                            </div>
                                        @endforeach
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    @endforeach
                </li>
            @endforeach
        @else
            @foreach ($sparePartsProductTypes as $nomenclatureType => $sparePartsProductType)             
                <li class="spare__aside-nomenclature-type-item">
                    <div 
                        class="spare__aside-product-type"
                        :class="{ 'active': activeProductType === '{{ $sparePartsProductType['main_product_type'] }}' }"
                        x-on:click="activeProductType = (activeProductType === '{{ $sparePartsProductType['main_product_type'] }}' ? null : '{{ $sparePartsProductType['main_product_type'] }}')"
                        >
                        {{ $sparePartsProductType['main_product_type'] }}
                    </div>
                    @foreach ($sparePartsProductType['main_product_models'] as $key3 => $mainProductModel)
                        <div 
                            x-cloak
                            x-transition
                            x-show="activeProductType === '{{ $sparePartsProductType['main_product_type'] }}'"
                            data-main-product-model="{{ $mainProductModel }}"
                            class="spare__aside-product-model schemes">
                                - {{ $mainProductModel }}
                        </div>
                    @endforeach
                </li>
            @endforeach
        @endif
    </ul>
</div>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const productModels = document.querySelectorAll('.spare__aside-product-model.schemes');

        productModels.forEach(productModel => {
           const schemesBlock = document.querySelector('.spare__spare-schemes');
           const titleBlock = document.querySelector('.spare__page-subtitle');

            productModel.addEventListener('click', () => {
                if (productModel.classList.contains('active')) {
                    titleBlock.classList.remove('hidden');
                    schemesBlock.classList.add('hidden');

                    return;
                }

                titleBlock.classList.add('hidden');
                schemesBlock.classList.remove('hidden');

                window.dispatchEvent(new CustomEvent('load-spares', {
                    detail: {
                        itemId1c: null,
                        itemName: productModel.dataset.mainProductModel,
                    }
                }));
            });
        });
    });
</script>
