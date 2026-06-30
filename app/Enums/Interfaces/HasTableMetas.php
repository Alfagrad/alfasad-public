<?php

namespace App\Enums\Interfaces;

interface HasTableMetas
{

    public static function foreignPivotField(): string;
    public static function pivotField(): string;
    public static function pivotTable(): string;
}
