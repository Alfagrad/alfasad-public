@extends('includes.tables.opt_prices_to_base')

@section('category')

    <div class="catalog-lines-section_toggler-wrapper">

        <div class="catalog-lines-section_toggler js-catalog-toggler" data-cat_index="{{ $cat_index ?? 1 }}"
            title="Скрыть-показать товары категории - {{ is_string($cat) ? $cat : $cat?->name }}">
            -
        </div>

    </div>


    <div class="catalog-lines-section_catalog-name">
        {{ is_string($cat) ? $cat : $cat?->name }}
    </div>

@overwrite
