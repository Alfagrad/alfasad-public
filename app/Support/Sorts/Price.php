<?php

namespace App\Support\Sorts;

use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class Price extends Sort implements Sortable
{
    public function __invoke(Builder|Collection $data, string $direction = 'asc'): Builder|Collection
    {
        return $this->make($data, 'price_opt', $direction);
    }
}
