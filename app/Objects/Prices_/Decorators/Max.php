<?php

namespace App\Objects\Price\Decorators;

use App\Objects\Price\Decorators\Interfaces\PriceDecorable;
use TypeError;

class Max extends Decorator implements PriceDecorable
{

    private bool $need = true;

    private array $multiplayers = [];

    public function __construct(PriceDecorable $decorator, ...$multiplayers)
    {
        parent::__construct($decorator);
        $this->multiplayers = $multiplayers;
    }

    public function __invoke(): float
    {
        // return ($this->PriceDecorable)();
        $multiplayers = [];
        foreach ($this->multiplayers as $multiplayer) {
            if (!($multiplayer instanceof PriceDecorable)) {
                throw new TypeError(sprintf('Multiplayers expected %s. %s received', PriceDecorable::class, get_debug_type($multiplayer)));
            }
            $multiplayers[] = $multiplayer();
        }

        $price = ($this->decorator)();

        return $this->need && $price > 0
            ? $this->round(max(array_merge([$price], $multiplayers)))
            : $price;
    }
}
