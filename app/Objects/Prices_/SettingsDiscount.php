<?php

namespace App\Objects\Prices;

use App\Comparators\Interfaces\Comparable;
use App\Models\Discount;
use App\Objects\Formulas\Formula;

class SettingsDiscount
{

    public function __construct(
        public bool $need = true,
        public ?Discount $discount = null,
        public int $volume = 1,
        public ?Comparable $comparable = null
    ) {}

    public function formula(): Formula
    {
        return new Formula($this->discount?->value ?? 0);
    }

    /**
     * Инициализирует акцию, если она не установлена
     *
     * @param Discount $discount
     * @return self
     */
    public function init(Discount $discount): self
    {
        if (!$this->discount) {
            $this->discount = $discount;
        }
        return $this;
    }

    public function comparable(Comparable $comparable): self
    {
        $this->comparable = $comparable;
        return $this;
    }
}
