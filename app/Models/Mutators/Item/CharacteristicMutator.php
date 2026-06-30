<?php

namespace App\Models\Mutators\Item;

use App\Models\Characteristics\Characteristic;
use App\Models\Characteristics\Interfaces\Compareable;
use App\Models\Item;

class CharacteristicMutator
{

    public function __construct(private Item $item) {}

    public function is(Characteristic $characteristic): bool
    {
        return $characteristic->exists(array_keys($this->item->characteristics_json))
            && $characteristic->compareValue($this->item->characteristics_json[$characteristic->uuid()]?->value ?? null);
        // return $characteristic->exists($this->item->characteristics)
        //     && $characteristic->compareValue($this->item->characteristics->where('uuid', $characteristic->uuid())->first()?->pivot?->value);
    }

    public function __call(string $method, array $args): bool
    {
        $characteristic = str_replace('is', '', $method);
        $characteristic = Characteristic::instance($characteristic);
        return $this->is($characteristic);
    }
}
