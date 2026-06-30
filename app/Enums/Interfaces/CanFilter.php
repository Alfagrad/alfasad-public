<?php

namespace App\Enums\Interfaces;

interface CanFilter
{
    public static function only(...$keys): array;
}
