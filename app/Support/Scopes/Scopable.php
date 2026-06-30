<?php

namespace App\Support\Scopes;

use Illuminate\Contracts\Database\Eloquent\Builder;

interface Scopable
{
    public function __invoke(Builder $query): Builder;
}
