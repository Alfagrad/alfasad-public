<?php

namespace App\Enums;

use App\Http\Controllers\Catalogue\Queries\Battery;
use App\Http\Controllers\Catalogue\Queries\Cheap;
use App\Http\Controllers\Catalogue\Queries\Discounts;
use App\Http\Controllers\Catalogue\Queries\HDLine;
use App\Http\Controllers\Catalogue\Queries\Liquidation;
use App\Http\Controllers\Catalogue\Queries\NewItems;
use App\Http\Controllers\Catalogue\Queries\Receipts;
use App\Http\Controllers\Catalogue\Queries\SinglePower;

enum Promo: string
{
    case Liquidation = 'liquidation';
    case Discount = 'discount';
    case New = 'new';
    case Receipts = 'receipts';
    case SinglePower = 'single-power';
    case HDLine = 'hdline';
    case Cheap = 'cheap';
    case Battery = 'battery';

    public function icon(): string
    {
        return match ($this) {
            self::Liquidation => 'liquidation.png',
            self::Discount => 'discount.png',
            self::New => 'new-items.png',
            self::Receipts => 'weekly-reciepts.png',
            self::SinglePower => 'single-power.png',
            self::HDLine => 'hd_line_ico.svg',
            self::Cheap => 'cheap.png',
            self::Battery => 'liquidation.png',
        };
    }

    public function handler(): string
    {
        return match ($this) {
            self::Liquidation => Liquidation::class,
            self::Discount => Discounts::class,
            self::New => NewItems::class,
            self::SinglePower => SinglePower::class,
            self::Receipts => Receipts::class,
            self::HDLine => HDLine::class,
            self::Cheap => Cheap::class,
            self::Battery => Battery::class,
        };
    }

    public function name(): string
    {
        return match ($this) {
            self::Liquidation => 'Ликвидация товара',
            self::Discount => 'Акции и скидки',
            self::New => 'Все новинки (за 2 месяца)',
            self::Receipts => 'Поступления (за последние 7 дней)',
            self::SinglePower => 'Инструмент с единым аккумулятором',
            self::HDLine => 'HD Line',
            self::Cheap => 'Уцененные товары',
            self::Battery => 'Аккумуляторы',
        };
    }

    public function route(): string
    {
        return match ($this) {
            self::Liquidation => 'catalogue.liquidation',
            self::Discount => 'catalogue.discounts',
            self::New => 'catalogue.new-items',
            self::Receipts => 'catalogue.receipts',
            self::SinglePower => 'catalogue.single-power',
            self::HDLine => 'catalogue.hdline',
            self::Cheap => 'catalogue.cheap',
            self::Battery => 'catalogue.battery',
        };
    }

    public function url(): string
    {
        return match ($this) {
            self::Liquidation => 'liquidation',
            self::Discount => 'discounts',
            self::New => 'new-items',
            self::SinglePower => 'single-power',
            self::HDLine => 'hdline',
            self::Cheap => 'cheap',
            self::Battery => 'battery',
        };
    }

    public function disabled(): bool
    {
        return match ($this) {
            self::HDLine => true,
            self::Battery => true,
            default => false,
        };
    }
}
