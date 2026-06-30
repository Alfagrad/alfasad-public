<?php

namespace App\Livewire;

use App\Models\Item;
use Livewire\Component;
use Livewire\Attributes\On;

class ItemAnalogues extends Component
{
    public $itemId;
    public $itemAnalogues = null;
    public $loaded = false;
    
    public function mount($itemId)
    {
        $this->itemId = $itemId;
    }
    
    #[On('load-analogues')]
    public function loadAnalogues()
    {
        $item = Item::where('id_1c', $this->itemId)->first();
        
        $this->itemAnalogues = $item->related->analogues();
        
        $this->loaded = true;

        $this->dispatch('item-analogues-loaded');
    }
    
    public function render()
    {
        return view('livewire.item-analogues');
    }
}