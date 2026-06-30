<?php

namespace App\Support\Searches\Types;

use App\Enums\Searches;
use Illuminate\Contracts\Database\Eloquent\Builder;

class Page implements Searchable
{
    public static function search(Builder $builder, array $keywords, bool $condition = false): Builder
    {
        $type = Searches::fromRequest(request());

        $builder = match (true) {
            $type == Searches::Products => $builder->product(),
            $type == Searches::Spares => $builder->spare()->notInArchieve(),
            $type == 'out_of_amount' => $builder->outOfAmount(),
            default => $builder,
        };

        return $builder;
    }
}
