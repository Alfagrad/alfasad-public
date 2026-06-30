@props(['category' => null, 'items', 'singular' => false, 'autoclosed' => false, 'agreement' => null, 'showAnalogues' => true])

@use('App\Support\Comparators\Catalogue\Comparator')

@php

    $can = fn(): bool => user()->isCan('createItem', profile()->cart->main());

    $grid = [
        'catalogue:grid-cols-[6rem_auto_4rem_4rem_4rem_5rem_5rem]' => $can() && $cols['status'] == '111',
        'catalogue:grid-cols-[6rem_auto_0rem_4rem_4rem_5rem_5rem]' => $can() && $cols['status'] == '011',
        'catalogue:grid-cols-[6rem_auto_4rem_0rem_4rem_5rem_5rem]' => $can() && $cols['status'] == '101',
        'catalogue:grid-cols-[6rem_auto_4rem_4rem_0rem_5rem_5rem]' => $can() && $cols['status'] == '110',
        'catalogue:grid-cols-[6rem_auto_0rem_0rem_4rem_5rem_5rem]' => $can() && $cols['status'] == '001',
        'catalogue:grid-cols-[6rem_auto_0rem_4rem_0rem_5rem_5rem]' => $can() && $cols['status'] == '010',
        'catalogue:grid-cols-[6rem_auto_4rem_0rem_0rem_5rem_5rem]' => $can() && $cols['status'] == '100',
        'catalogue:grid-cols-[6rem_auto_0rem_0rem_0rem_5rem_5rem]' => $can() && $cols['status'] == '000',
        'catalogue:grid-cols-[6rem_auto_6rem]' => !$can(),
        'grid-cols-5',
    ];

    $lastCategory = [
        'discount',
        'new',
        'receipts',
    ];

    $collapesedCategoriesPath = [
        'catalogue/discount',
        'catalogue/new',
        'catalogue/receipts',
    ];

    $isCollapesedCategory = function() use ($collapesedCategoriesPath, $lastCategory): bool
    {
        if (in_array(request()->path(), $collapesedCategoriesPath)) {
            return true;
        } else if (in_array(session()->get('last_category'), $lastCategory) && request()->path() != 'search/page') {
            return true;
        }

        return false;
    };

@endphp

<div {{ $attributes->class(
    array_merge(
        ['items _catalog-page_catalog-lines-block grid mt-1px', 'singular' => $singular, 'autoclosed' => $autoclosed],
        $grid,
    ),
) }}
     data-id_1c="{{ is_string($category) ? '' : $category?->id_1c }}"
     data-parent_id_1c="{{ is_string($category) ? '' : $category?->parent_id_1c }}"
     data-href="{{ route('catalogue.index', is_string($category) ? '' : $category?->id_1c) }}">

    @if ($category)

        @if (request()->get('page', 1) <= 1)
            <x-catalogue.titles.catalogue :$category />
        @endif

        <div class="js-lines-block contents"
            style="{{ $isCollapesedCategory() ? 'display:none;' : '' }}">

            @foreach ($items ?? [] as $item)
                @if (!request()->has('sort'))
                    @if ($loop->first && ($message = Comparator::compare(session('lastLazyItemPreviousQuery'), $item)))
                        <x-catalogue.titles.catalogue :category="$message" />
                    @elseif (!$loop->first && ($message = Comparator::compare($items[$loop->iteration - 2], $item)))
                        <x-catalogue.titles.catalogue :category="$message" />
                    @endif
                @endif

                <div @class([
                    'js-item js-filtred-item js-item-element contents',
                    'js_new_item' => $item->is_new_item,
                    'js-avalible-item' => $item->amount->exists(),
                    'js-soon' => $item->expected_date->isExpected(),
                    'js_action' => $item->discount->suitable()->exists,
                ])
                     data-name="{{ $item->name }}">
                    <x-item.image @class([
                        'bg-green-50' =>
                            request()->routeIs('catalogue.index') &&
                            $item->segment->isLiquidation(),
                    ])
                                  :$item />

                    <x-item.name
                        @class([
                            'col-span-4 catalogue:col-span-1',
                            'bg-green-50' =>
                                request()->routeIs('catalogue.index') &&
                                $item->segment->isLiquidation(),
                        ])
                        :$item
                        :$isAuth
                        :showAnalogues="$showAnalogues" />

                    <x-catalogue.actions.catalogue :$item
                                                   :$agreement />

                    <div class="catalogue-divider"></div>
                </div>
            @endforeach

        </div>

    @endif

</div>
