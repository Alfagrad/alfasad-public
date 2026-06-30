<?php

namespace App\Observers;

use App\Models\Item;
use App\Models\Mutators\Item\SizeMutator;

class ItemObserver
{

    public function creating(Item $item): Item
    {
        return $this->sizeAccessor($item);
    }

    public function updating(Item $item): Item
    {
        return $this->sizeAccessor($item);
    }

    private function sizeAccessor(Item $item): Item
    {
        $sizeMutator = new SizeMutator();
        $item->depth = $sizeMutator->setValue($item->depth)->__invoke();
        $item->height = $sizeMutator->setValue($item->height)->__invoke();
        $item->width = $sizeMutator->setValue($item->width)->__invoke();
        return $item;
    }
}
