<?php

namespace App\Models\Collections;

use Illuminate\Database\Eloquent\Collection;

class ItemOrders extends Collection
{

    public function products(): self
    {
        return $this->filterByComponentType(0);
    }

    public function spares(): self
    {
        return $this->filter(
            fn($itemOrder) => ($itemOrder->item->attributes_json['is_component']?->value ?? 0) == 1 || $itemOrder->item->is_spare
        );
    }

    public function works(): self
    {
        return $this->filterByComponentType(2);
    }

    private function filterByComponentType(int $type): self
    {
        return $this->filter(
            fn($itemOrder) => ($itemOrder->item->attributes_json['is_component']?->value ?? 0) == $type && (app('isClient') || !$itemOrder->item->is_spare),
        );
        // return $this->filter(
        //     fn($itemOrder) => $itemOrder->item->whereAttribute('is_component', $type),
        // );
    }
}
