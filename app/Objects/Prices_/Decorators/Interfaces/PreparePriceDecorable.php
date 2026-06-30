<?php

namespace App\Objects\Price\Decorators\Interfaces;

interface PriceDecorable
{

    public function __invoke(): float;
}
