<?php

namespace App\Objects\Prices;

use App\Objects\Price\Decorators\Interfaces\PriceDecorable;
use App\Objects\Price\Decorators\Rub;
use App\Objects\Price\Decorators\Usd;
use App\Objects\Price\Decorators\UsdToRub;
use App\Objects\Price\Prices;

class BasePrice
{
    protected string $rubKey = '';
    protected string $usdKey = '';
    protected Settings $settings;

    public function __construct(private Prices $prices, ?Settings $settings = null)
    {
        $this->settings = $settings ?? new SettingsPrice;
    }

    public function rub(): PriceDecorable
    {
        $price = $this->price($this->rubKey);
        $price = $price > 0
            ? new Rub($price)
            : new UsdToRub($this->usd());
        return $price;
    }

    public function usd(): PriceDecorable
    {
        return new Usd($this->price($this->usdKey));
    }

    protected function price(string $key): string
    {
        return $this->prices->$key;
    }
}
