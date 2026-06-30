<?php

namespace App\Models\Mutators\Item;

use App\Comparators\Interfaces\Comparable;
use App\Comparators\Truth;
use App\Enums\PriceSegmentPartner;
use App\Enums\PriceTypes;
use App\Models\Discount as ModelsDiscount;
use App\Models\Item;
use App\Objects\Currencies\Currency as CurrenciesCurrency;
use App\Objects\Price\Pipes\Agreement;
use App\Objects\Price\Pipes\CompareWithMin;
use App\Objects\Price\Pipes\Currency;
use App\Objects\Price\Pipes\Discount;
use App\Objects\Price\Pipes\Nds;
use App\Objects\Price\Pipes\PriceType;
use App\Objects\Price\Pipes\SegmentPartner;
use App\Objects\Price\Pipes\ToCurrency;
use App\Objects\Price\Pipes\UsdToRub;
use App\Objects\Price\Prices;
use App\Objects\Price\SettingsPrice;
use App\Objects\Price\SettingsAgreement;
use App\Objects\Price\SettingsDiscount;
use Illuminate\Pipeline\Pipeline;

class PriceMutatorNew
{

    /** Самая выгодня акция */
    private ?ModelsDiscount $discount = null;

    public function __construct(private Item $item)
    {
        $this->discount = $this->item->discount->suitable();
    }

    public function mr(?SettingsPrice $settings = null): float
    {

        /** Настройки */
        $settings ??= new SettingsPrice();
        $settings->discount->init($this->discount)->comparable($this->can_mrc_discountable());

        /** Основная цена */
        $pipes = [
            new PriceType(PriceTypes::Mr),
            new Currency($settings->currency),
            new ToCurrency
        ];

        $currency = app(Pipeline::class)->send($this->prices())
            ->through($pipes)
            ->thenReturn();

        $pipes = [
            new UsdToRub($settings->currency),
            new Discount($settings->discount)
        ];

        $currency = app(Pipeline::class)->send($currency)
            ->through($pipes)
            ->thenReturn();

        return $currency->get();
    }

    public function opt(?SettingsPrice $settings = null): float
    {
        $pipeline = new Pipeline();

        /** Настройки */
        $settings ??= new SettingsPrice();
        $settings->init(new SettingsAgreement(item: $this->item));
        $settings->discount->init($this->item->discount->suitable());

        /** Основная цена */
        $pipes = [
            new SegmentPartner($settings->priceSegmentPartner),
            new PriceType($settings->priceType),
            new Currency($settings->currency),
            new ToCurrency
        ];

        $currency = $pipeline->send($this->prices())
            ->through($pipes)
            ->thenReturn();

        $pipes = [
            new UsdToRub($settings->currency),
            new Agreement($settings->agreement),
            new Discount($settings->discount),
            new Nds($settings->nds),
            new CompareWithMin($this->min($settings)),
        ];

        $currency = $pipeline->send($currency)
            ->through($pipes)
            ->thenReturn();

        return $currency->get();
    }

    public function min(?SettingsPrice $settings = null): CurrenciesCurrency|float
    {
        $pipeline = new Pipeline();

        $min = $pipeline->send($this->prices())
            ->through([
                new PriceType(PriceTypes::Min),
                new Currency($settings->currency),
                new ToCurrency
            ])
            ->thenReturn();

        $min = $pipeline->send($min)
            ->through([
                new UsdToRub($settings->currency),
                new Nds($settings->nds)
            ])
            ->thenReturn();

        return $min;
    }

    public function base(): float
    {
        $price = $this->opt(new SettingsPrice(new SettingsDiscount(false), new SettingsAgreement(false), PriceSegmentPartner::DEFAULT));
        return $price;
    }

    /** Выгода - разница между базовой Д и персональной */
    public function benefit(?float $opt = null, ?float $base = null): float
    {
        $opt ??= $this->opt();
        $base ??= $this->base();
        return match (true) {
            min($opt, $base) <= 0 => 0, // Одна из цен меньше или равна нулю
            default => round(($base - $opt) / $base  * 100, 2)
        };
    }

    /** Есть ли выгода */
    public function is_benefited(?float $opt = null, ?float $base = null): bool
    {
        $opt ??= $this->opt();
        $base ??= $this->base();
        return $opt != $base;
    }

    public function can_mrc_discountable(): Comparable
    {
        return new Truth($this->discount, 'apply_to_mrc');
    }

    public function prices(): Prices
    {
        // dd($this->item->getRawOriginal('prices_json'));
        return new Prices(
            !$this->item->getRawOriginal('prices_json') ? $this->item->prices : $this->item->prices_json
            // $this->item->relationLoaded('prices') ? $this->item->prices : $this->item->prices_json
        );
    }
}
