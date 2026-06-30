<?php

namespace App\Objects\Currencies;

abstract class Currency
{

    protected float $price;

    public function __construct(float $price)
    {
        $this->set($price);
    }

    public function get(): float
    {
        return $this->price;
    }

    public function set(float $price): void
    {
        $this->price = $this->round($price);
    }

    public function round(float $price): float
    {
        return round($price, 2);
    }

    public function __toString(): string
    {
        return $this->get();
    }
}
