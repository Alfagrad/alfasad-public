<?php

namespace App\Actions\Catalogue\Interfaces;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;

interface Queryable
{
    public function __invoke(array|Collection $uuids): Builder;
}
