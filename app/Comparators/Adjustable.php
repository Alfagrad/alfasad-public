<?php

namespace App\Comparators;

use App\Comparators\Interfaces\SpecifyComparable;
use App\Models\Item;

class Adjustable implements SpecifyComparable
{

    public function __construct(protected mixed $data = null) {}

    /**
     * Item is adjustable
     *
     * @param Item $data
     * @return boolean
     */
    public function compare(mixed $data = null): bool
    {
        if ((!$this->data instanceof Item)) {
            return false;
        }
        return !(bool)$this->data->is_adjustable;
    }
}
