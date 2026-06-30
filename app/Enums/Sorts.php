<?php

namespace App\Enums;

use App\Support\Sorts\Availability;
use App\Support\Sorts\Name;
use App\Support\Sorts\Price;
use App\Support\Sorts\Sortable;

enum Sorts: string
{
    case AvailabilityDesc = 'availability-desc';
    case NameAsc = 'name-asc';
    case PriceAsc = 'price-asc';
    case PriceDesc = 'price-desc';

    public static function default(): self
    {
        return self::AvailabilityDesc;
    }

    /** Создпет экземпляр sort = availability-asc */
    public static function make(?string $sort = ''): self
    {
        return self::tryFrom(strtolower($sort)) ?? self::default();
    }

    public function direction(): string
    {
        return explode('-', $this->value)[1] ?? 'asc';
    }

    /** Инстанс класса сортировки */
    public function instance(): Sortable
    {
        return match ($this) {
            self::AvailabilityDesc => new Availability(),
            self::NameAsc => new Name(),
            self::PriceAsc,
            self::PriceDesc => new Price(),
            default => new Availability(),
        };
    }

    public function title(): string
    {
        return match ($this) {
            self::AvailabilityDesc => 'По доступности',
            self::NameAsc => 'По имени',
            self::PriceAsc => 'Дешевые',
            self::PriceDesc => 'Дорогие',
            default => '',
        };
    }
}
