<?php

namespace App\Models\Adaptors\V2;

interface Adaptorable
{

    public function __invoke(array $data): array;
}
