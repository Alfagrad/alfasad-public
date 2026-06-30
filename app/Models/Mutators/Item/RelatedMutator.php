<?php

namespace App\Models\Mutators\Item;

use App\Models\Item;
use App\Models\Traits\CanCall;

class RelatedMutator
{
    use CanCall;

    public function __construct(private Item $item) {}
}
