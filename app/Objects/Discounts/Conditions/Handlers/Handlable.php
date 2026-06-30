<?php

namespace App\Objects\Discounts\Conditions\Handlers;

interface Handlable
{

    public function __invoke(array $data): array;
}
