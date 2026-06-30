<?php

namespace App\View\Components\Catalogue\Actions;

use App\Support\ValueObjects\PriceValueObject;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

abstract class Base extends Component
{

    public ?PriceValueObject $optWithDiscount = null; // Оптовая цена со скидкой
    public ?PriceValueObject $optWithoutDiscount = null; // Оптовая цена без скидки
    // public ?float $optWithDiscount = null; // Оптовая цена со скидкой
    // public ?float $optWithoutDiscount = null; // Оптовая цена без скидки

    public function __construct()
    {
        if (!$this->isCan()) {
            return;
        }

        $this->optWithDiscount = $this->item->price_opt;
        $this->optWithoutDiscount = $this->item->price_opt_d;

        // $this->optWithDiscount = $this->item->price->opt();
        // $this->optWithoutDiscount = $this->item->price->base();
    }

    public function render(): View|Closure|string
    {
        return view('components.catalogue.actions.base');
    }

    /** Может ли пользователь видеть оптовую цену */
    public function isCan(): bool
    {
        return user()->isCan('createItem', profile()->cart->main());
    }

    /** Может ли пользователь видеть цены и остатки (от Сервиса)*/
    public function isCanViewPrice(): bool
    {
        return user()->isCan('viewPrice', $this->item);
    }

    /** Есть ли разница между ценой со скидкой и без */
    public function isOptDiscounted(): bool
    {
        // return $this->item->price->is_benefited($this->optWithDiscount, $this->optWithoutDiscount)
        return $this->optWithDiscount->compare($this->optWithoutDiscount)
            && $this->item->discount->canShowDiscountPrices();
    }

    /** Выгода */
    public function benefit(): float
    {
        return $this->item->price->benefit($this->optWithDiscount, $this->optWithoutDiscount);
    }

    /** Выгода */
    public function benefitRub(): float
    {
        return $this->optWithoutDiscount->price() - $this->optWithDiscount->price();
    }

    /** Определяет тип компонента */
    public function is(string $component = ''): bool
    {
        return strtolower(class_basename($this)) == strtolower($component);
    }
}
