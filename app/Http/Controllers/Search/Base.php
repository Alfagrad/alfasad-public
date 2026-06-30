<?php

namespace App\Http\Controllers\Search;

use App\Http\Controllers\Controller;

abstract class Base extends Controller
{
    protected function keywords(?string $keywords = ''): array
    {
        return array_values(array_filter(explode(' ', $keywords)));
    }
}
