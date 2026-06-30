<?php

namespace App\Models\Characteristics;

use App\Models\Characteristics\Interfaces\Comparatorable;
use App\Models\Characteristics\Interfaces\Uuidable;
use App\Models\Item;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

abstract class Characteristic
{

    public static function instance(string $name): self
    {
        return app(sprintf('%s\%s', __NAMESPACE__, $name));
    }

    public function exists(array $characteristics): bool
    {
        if (!$this->isUuidable()) {
            return false;
        }
        return in_array($this->uuid(), $characteristics);
    }

    // public function exists(Collection $characteristics): bool
    // {
    //     if (!$this->isUuidable()) {
    //         return false;
    //     }
    //     return in_array($this->uuid(), $characteristics->pluck('uuid')->toArray());
    // }

    public function compareValue(mixed $value): bool
    {
        if (!$this->isComparable()) {
            return true;
        }
        return $this->comparator()->compare($value);
    }

    public function query(Builder $item): Builder
    {
        if ($this->isUuidable() && $this->isComparable()) {
            $item->whereHasPivot('characteristics', $this->uuid(), operator: '=', value: $this->comparator()->reference(), relatedColumn: 'uuid');
        }
        return $item;
    }

    public function isComparable(): bool
    {
        return is_a($this, Comparatorable::class);
    }

    public function isUuidable(): bool
    {
        return is_a($this, Uuidable::class);
    }
}
