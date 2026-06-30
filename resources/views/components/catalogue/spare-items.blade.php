@props(['category' => null, 'items', 'singular' => false, 'autoclosed' => false, 'agreement' => null, 'showAnalogues' => true])

@use('App\Support\Comparators\Catalogue\Comparator')

@php
    $can = fn(): bool => user()->isCan('createItem', profile()->cart->main());
@endphp

<div {{ $attributes->class(
    array_merge(
        ['singular' => $singular],
    ),
) }}
     data-id_1c="{{ is_string($category) ? '' : $category?->id_1c }}"
     data-parent_id_1c="{{ is_string($category) ? '' : $category?->parent_id_1c }}"
     data-href="{{ route('catalogue.index', is_string($category) ? '' : $category?->id_1c) }}">

    @if ($category)
        <div class="js-lines-block contents">

            @foreach ($items ?? [] as $item)
                <div 
                    class="spare__item"
                    @class([
                        'js-item js-filtred-item js-item-element contents',
                        'js_new_item' => $item->is_new_item,
                        'js-avalible-item' => $item->amount->exists(),
                        'js-soon' => $item->expected_date->isExpected(),
                        'js_action' => $item->discount->suitable()->exists,
                    ])
                     data-name="{{ $item->name }}">
                    <x-item.image @class([
                        'spare__item-img',
                        'bg-green-50' =>
                            request()->routeIs('catalogue.index') &&
                            $item->segment->isLiquidation(),
                    ])
                                  :$item />

                    <x-item.spare-name
                        @class([
                            'spare__item-title',
                            'bg-green-50' =>
                                request()->routeIs('catalogue.index') &&
                                $item->segment->isLiquidation(),
                        ])
                        :$item
                        :$isAuth
                        :showAnalogues="$showAnalogues" />

                    <x-catalogue.actions.catalogue-spare :$item
                                                   :$agreement />
                </div>
            @endforeach

        </div>

    @endif

</div>
