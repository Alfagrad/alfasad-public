<?php

namespace App\Http\Controllers\Catalogue\Queries\Sorts;

use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class Availability extends Sort implements Sortable
{
    public function __invoke(Builder|Collection $data, string $direction = 'desc'): Builder|Collection
    {
        $data = $this->sort($data, 'amount > 0', $direction);
        $data = $this->sort($data, 'quality', $this->inverDirection($direction));
        $data = $this->sort($data, 'expected > 0', $direction);
        // $data = $this->sort($data, 'items.name', $this->inverDirection($direction));
        return $data;
    }
}
