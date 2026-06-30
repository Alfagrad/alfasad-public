<?php

namespace App\Objects\Decorators\Currency;


class Decorator
{

    public function __construct(protected Currencyable $decorator) {}
}
