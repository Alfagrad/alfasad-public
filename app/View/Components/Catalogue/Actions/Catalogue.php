<?php

namespace App\View\Components\Catalogue\Actions;

use App\Models\Agreement;
use App\Models\Item;
use App\Objects\Price\SettingsDiscount;
use App\Objects\Price\SettingsPrice;
use App\Support\ValueObjects\PriceValueObject;
use Closure;
use Illuminate\Contracts\View\View;

class Catalogue extends Base
{

    public ?PriceValueObject $mrcWithDiscount = null; // МРЦ со скидкой
    public ?PriceValueObject $mrcWithoutDiscount = null; // МРЦ без скидки
    public ?float $markup = null; // Наценка МРЦ
    public ?string $benefit1 = ''; // Скидка от МРЦ

    public function __construct(public Item $item, public ?int $cartId = null, public ?Agreement $agreement = null)
    {
        parent::__construct();

        $this->agreement ??= new Agreement();

        $this->mrcWithoutDiscount = $this->item->price_mr_undiscounted;
        $this->mrcWithDiscount = $this->item->price_mr;

        if (!$this->isCan()) {
            return;
        }

        $this->markup = $this->item->markup;
        $this->benefit1 = $this->item->benefit;
    }

    public function render(): View|Closure|string
    {
        return view('components.catalogue.actions.catalogue');
    }

    /** Есть ли разница между ценой со скидкой и без */
    public function isMrcDiscounted(): bool
    {
        return $this->mrcWithDiscount->compare($this->mrcWithoutDiscount) && $this->item->discount->canShowDiscountPrices();
    }
}
