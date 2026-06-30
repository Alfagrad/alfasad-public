<?php

namespace App\Models\Mutators\Item;

use App\Comparators\Adjustable;
use App\Comparators\Also;
use App\Comparators\Interfaces\CompositeComparable;
use App\Comparators\Truth;
use App\Enums\PriceSegmentPartner;
use App\Models\Discount;
use App\Models\Item;
use App\Objects\Formulas\AgreementFormula;
use App\Objects\Formulas\Formula;
use App\Objects\Price\Decorators\Agreement;
use App\Objects\Price\Decorators\Discount as DecoratorsDiscount;
use App\Objects\Price\Decorators\Interfaces\PriceDecorable;
use App\Objects\Price\Decorators\Max;
use App\Objects\Price\Decorators\Usd;
use App\Objects\Price\Decorators\UsdToRub;
use App\Objects\Price\MinPrice;
use App\Objects\Price\MrPrice;
use App\Objects\Price\OptPrice;
use App\Objects\Price\Prices;

class PriceMutator
{

    private ?PriceDecorable $opt = null;
    private ?PriceDecorable $mr = null;
    private ?PriceDecorable $optDiscounted = null;
    private ?PriceDecorable $mrDiscounted = null;
    private ?Discount $discount = null;
    private ?PriceSegmentPartner $priceSegment = null;

    public function __construct(private Item $item)
    {
        $this->discount();
        $this->calculateOpt();
        $this->calculateMr();
    }

    public function discount(int $volume = 1, ?Discount $discount = null): self
    {
        $this->discount = $discount ?? $this->item->discount->suitable($volume);
        $this->calculateOpt();
        return $this;
    }

    public function calculateMr(?PriceDecorable $price = null): self
    {
        $decorator = $price ?? $this->mr()->rub();
        $this->mr = $decorator;

        /** Скидка/Акция */
        $value = $this->discount->value;
        if ($value != 0) {
            $decorator = new DecoratorsDiscount($decorator, new Formula($value), $this->can_mrc_discountable());
        }
        $this->mrDiscounted = $decorator;

        return $this;
    }

    public function calculateOpt(?PriceDecorable $price = null): self
    {
        $decorator = $price ?? $this->opt()->rub(null, $this->priceSegment);
        $compareWithMinMethod = $decorator instanceof Usd
            ? 'compareWithMinUsd'
            : 'compareWithMinRub';

        /** Соглашение */
        $agreement = profile()->agreement;
        if ($agreement) {
            $isAdjustable = new Also(
                new Adjustable($this->item)
            );
            $decorator =  new Agreement($decorator, new AgreementFormula($agreement, $this->item), $isAdjustable);
        }
        $decorator = $this->$compareWithMinMethod($decorator);
        $this->opt = $decorator;

        /** Скидка/акция */
        $value = $this->discount->value;
        if ($value != 0) {
            $decorator = new DecoratorsDiscount($decorator, new Formula($value));
        }
        $decorator = $this->$compareWithMinMethod($decorator);
        $this->optDiscounted = $decorator;

        return $this;
    }

    public function discounted(): PriceDecorable
    {
        return $this->optDiscounted;
    }

    public function discounted_mr(): PriceDecorable
    {
        return $this->mrDiscounted;
    }

    public function can_mrc_discountable(): CompositeComparable
    {
        $this->discount();
        return new Truth($this->discount, 'apply_to_mrc');
    }

    public function exists(): bool
    {
        return true;
        return $this->rub()->__invoke() > 0;
    }

    public function min(): MinPrice
    {
        return new MinPrice($this->prices());
    }

    public function mr(): MrPrice
    {
        return new MrPrice($this->prices());
    }

    public function rub(): PriceDecorable
    {
        return $this->opt;
    }

    public function rub_mr(): PriceDecorable
    {
        return $this->mr;
        return $this->mr()->rub();
    }

    public function compareWithMinRub(PriceDecorable $price, ...$decorators): PriceDecorable
    {
        return new Max($price, $this->min()->rub(), ...$decorators);
    }

    public function compareWithMinUsd(PriceDecorable $price, ...$decorators): PriceDecorable
    {
        // $min = $price->head()->isUsd() ? new UsdToRub($this->min()->usd()) : $this->min()->rub();
        // $check = fn(PriceDecorable $decorator): bool => $decorator instanceof UsdToRub;
        // $head = $price->head($check);
        // dd($price, $price->head($check));
        // $min = match(true){

        // }
        // $min = $price->head($check)->isUsd()
        //     ? new UsdToRub($this->min()->usd())
        //     : $this->min()->rub();
        return new Max($price, $this->min()->usd(), ...$decorators);
    }

    public function opt(): OptPrice
    {
        return new OptPrice($this->prices());
    }

    public function prices(): Prices
    {
        return new Prices($this->item->prices);
    }

    public function priceSegment(PriceSegmentPartner $segment): self
    {
        $this->priceSegment = $segment;
        $this->calculateOpt();
        return $this;
    }
}
