<?php

namespace App\Livewire;

use App\Models\Item;
use Livewire\Component;
use Livewire\Attributes\On;

class ItemBuyWithProducts extends Component
{
    public $itemId;
    public $buyWithProducts = null;
    public $loaded = false;
    
    public function mount($itemId)
    {
        $this->itemId = $itemId;
    }
    
    #[On('load-buy-with-products')]
    public function loadByWithProducts()
    {
        $item = Item::where('id_1c', $this->itemId)->first();
        
        $this->buyWithProducts = $item->related->buyWith();
        
        $this->loaded = true;

        $this->dispatch('buy-with-products-loaded');
    }
    
    public function render()
    {
        return view('livewire.item-buy-with-products');
    }
}