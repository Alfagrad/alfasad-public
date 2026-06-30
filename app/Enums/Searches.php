<?php

namespace App\Enums;

use Illuminate\Http\Request;

enum Searches: string
{
    case Products = 'products';
    case Spares = 'spares';

    public static function default(): self
    {
        return self::Products;
    }

    public function title(): string
    {
        return match ($this) {
            self::Products => 'Товары',
            self::Spares => 'Запчасти',
        };
    }

    public static function fromRequest(?Request $request = null): self
    {
        $request ??= request();
        return self::tryFrom($request->search_type) ?? self::default();
    }
}
