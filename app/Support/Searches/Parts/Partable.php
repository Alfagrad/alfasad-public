<?php

namespace App\Support\Searches\Parts;

use Illuminate\Contracts\Database\Eloquent\Builder;

interface Partable
{
    public static function get(array $keywords): Builder;
}
