<?php

namespace App\Support\Searches\Types;

use Illuminate\Contracts\Database\Eloquent\Builder;

interface Searchable
{
    public static function search(Builder $builder, array $keywords): Builder;
}
