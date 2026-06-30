<?php

namespace App\Livewire;

use App\Models\Item;
use Livewire\Component;
use Livewire\Attributes\On;

class ItemConsumables extends Component
{
    public $itemId;
    public $itemConsumables = null;
    public $loaded = false;
    
    public function mount($itemId)
    {
        $this->itemId = $itemId;
    }
    
    #[On('load-consumables')]
    public function loadConsumables()
    {
        $item = Item::where('id_1c', $this->itemId)->first();
        
        $this->itemConsumables = $item->related->dontForgetBuy();
        
        $this->loaded = true;

        $this->dispatch('item-consumables-loaded');
    }
    
    public function render()
    {
        return view('livewire.item-consumables');
    }
}