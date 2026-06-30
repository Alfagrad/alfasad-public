<?php

namespace App\Objects\Discounts\Conditions\Handlers;

class Simple implements Handlable
{

    public function __invoke(array $data): array
    {
        return $data;
    }
}
