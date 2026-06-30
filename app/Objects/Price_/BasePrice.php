<?php

namespace App\Objects\Price;

use App\Enums\PriceSegmentPartner;
use App\Objects\Price\Decorators\Interfaces\PriceDecorable;
use App\Objects\Price\Decorators\Price;
use App\Objects\Price\Decorators\Rub;
use App\Objects\Price\Decorators\Usd;
use App\Objects\Price\Decorators\UsdToRub;

class BasePrice
{

    protected string $rubKey = '';
    protected string $usdKey = '';

    public function __construct(private Prices $prices) {}

    public function __invoke(): PriceDecorable
    {
        return $this->first($this->rubKey, $this->usdKey);
    }

    public function discounted(PriceDecorable $decorator, float $value = 0): PriceDecorable
    {
        // if ($value > 0) {
        //     $decorator = new Discount($decorator, new Formula($value));
        // }

        return $decorator;
    }

    public function first(string $rubKey, string $usdKey): PriceDecorable
    {
        $priceRub = $this->where($rubKey);
        return $priceRub > 0
            ? new Rub($priceRub)
            : new UsdToRub(new Usd($this->where($usdKey)));
    }

    public function rub(?float $price = null, ?PriceSegmentPartner $priceSegment = null): PriceDecorable
    {
        $price ??= $this->where($this->rubKey);
        $price = $price > 0
            ? $this->priceDecorator($price, Rub::class)
            : new UsdToRub($this->usd(null, $priceSegment));
        return $price;
    }

    public function usd(?float $price = null, ?PriceSegmentPartner $priceSegment = null): PriceDecorable
    {
        $price ??= $this->where($this->usdKey);
        return $this->priceDecorator($price, Usd::class);
    }

    // public function rub(): PriceDecorable
    // {
    //     $priceRub = $this->where($this->rubKey);
    //     return $priceRub > 0
    //         ? $this->priceDecorator($priceRub)
    //         : new UsdToRub($this->usd());
    // }

    // public function usd(): PriceDecorable
    // {
    //     return $this->priceDecorator($this->where($this->usdKey))->usd();
    // }

    protected function priceDecorator(float $price, ?string $class = null): PriceDecorable
    {
        $class ??= Price::class;
        return app($class, compact('price'));
        return new Price($price);
    }

    protected function where(string $slug): float
    {
        return $this->prices->$slug ?? 0;
    }

    protected function whereIn(...$slugs): float
    {
        foreach ($slugs as $slug) {
            if (($price = $this->prices->$slug) > 0) {
                return $price;
            }
        }
        return 0;
    }
}
