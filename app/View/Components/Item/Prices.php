<?php

namespace App\View\Components\Item;

use App\Models\Discount;
use App\Models\Item;
use App\Objects\Price\SettingsDiscount;
use App\Objects\Price\SettingsPrice;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Prices extends Component
{

    public ?Discount $discount = null; // Самая подходящая скидка
    public ?float $optWithDiscount = null; // Оптовая цена с учетом скидки
    public ?float $optWithoutDiscount = null; // Оптовая цена без скидки
    public ?float $optBaseWithoutDiscount = null; // Базовая Д оптовая цена без скидки
    public ?float $benefit = null; // Выгода между базовой Д и текущей ценой
    public ?float $optOriginal = null; // Оптовая цена годного товара
    public ?float $mrWithoutDiscount = null; // Минимальная розничная цена без скидки
    public ?float $mrWithDiscount = null; // Минимальная розничная цена с учетом скидки
    public ?float $markup = null; // Наценка

    public function __construct(public Item $item)
    {
        $this->mrWithoutDiscount = $this->item->price->mr(new SettingsPrice(new SettingsDiscount(false)));
        $this->mrWithDiscount = $this->item->price->mr();

        if (!$this->isCan()) {
            return;
        }

        $this->discount = $this->item->discount->suitable();
        $this->optWithDiscount = $this->item->price->opt();
        $this->optWithoutDiscount = $this->item->price->opt(new SettingsPrice(new SettingsDiscount(false)));
        $this->optBaseWithoutDiscount = $this->item->price->base();
        $this->benefit = $this->item->benefit;
        $this->markup = $this->item->markup;
    }

    public function render(): View|Closure|string
    {
        return view('components.item.prices');
    }

    /** Может ли пользователь видеть оптовую цену */
    public function isCan(): bool
    {
        return user()->isCan('createItem', profile()->cart->main());
    }

    /** Есть ли разница между сегментной и базовой ценами */
    public function isBenefited(): bool
    {
        return $this->optWithDiscount != $this->optBaseWithoutDiscount;
    }

    /** Есть ли разница между МРЦ и оптовой */
    public function isMrDiscounted(): bool
    {
        return $this->mrWithDiscount != $this->mrWithoutDiscount;
    }

    /** Есть ли акционная цена */
    public function isOptDiscounted(): bool
    {
        return $this->optWithDiscount != $this->optWithoutDiscount;
    }

    /** Нужно ли показывать правую колонку */
    public function rightBlock(): bool
    {
        return $this->isOptDiscounted() || $this->optOriginal;
    }
}
