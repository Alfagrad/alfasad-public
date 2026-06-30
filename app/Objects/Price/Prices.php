<?php

namespace App\Objects\Price;

use Illuminate\Support\Collection;

class Prices extends Collection
{

    public function __get($slug)
    {
        return $this->where('slug', $slug)->first()?->pivot->value ?? 0;
    }
}
