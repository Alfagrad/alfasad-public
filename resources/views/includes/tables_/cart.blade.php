@extends('includes.tables.name', ['lineView' => 'cart'])

@section('select')

    <div class="table-small">
        <input wire:model.live='isCartItemsSelectedFull' type="checkbox" title="Выбрать все">
    </div>

    {{-- Фото --}}
    <div class="table-middle"></div>

@overwrite


@section('calculated_prices')

    <div class="table-middle">Цена</div>
    <div class="table-middle">Скидка / Надбавка</div>
    <div class="table-middle">Цена рассчетная</div>

@overwrite


@section('total')

    <div class="table-small">Вес</div>
    <div class="table-middle">Итого</div>

@overwrite


@section('delete')

    <div class="table-small"></div>

@overwrite
