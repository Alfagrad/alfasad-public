<?php

namespace App\Livewire;

use App\Models\Item;
use App\Repositories\ItemRepository;
use Livewire\Component;
use Livewire\Attributes\On;

class ItemSpares extends Component
{
    public $schemes = [];
    public $item = null;
    public $loaded = false;
    
    
    #[On('load-spares')]
    public function loadSpares($itemId1c, $itemName = null)
    {
        if ($itemName) {
            $this->item = Item::where('name', 'LIKE', '%' . $itemName . '%')
                ->inAmount()
                ->notCheap()
                ->first() ?? null;
        } else {
            $this->item = Item::where('id_1c', $itemId1c)
                ->first();
        }
        
        if ($this->item) {
            $this->item->load([
                'schemes' => fn($query) => $query->with([
                    'spares' => fn($query) => app(ItemRepository::class)->catalogue($query)
                ]),
            ]);

            $this->schemes = $this->item->schemes;
        }

        $this->loaded = true;

        $this->dispatch('spares-loaded');
    }
    
    public function render()
    {
        return view('livewire.item-spares');
    }
}