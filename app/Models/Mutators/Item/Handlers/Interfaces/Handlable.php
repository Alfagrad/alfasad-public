<?php

namespace App\Models\Mutators\Item\Handlers\Interfaces;

interface Handlable
{
    public function __invoke(...$args): mixed;
}
