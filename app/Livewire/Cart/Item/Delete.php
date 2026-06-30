<?php

namespace App\Livewire\Cart\Item;

use Livewire\Attributes\Locked;
use Livewire\Attributes\Validate;
use Livewire\Component;

class Delete extends Component
{

    // protected $skipRender = true;

    // #[Locked]
    // #[Validate('required|uuid')]
    protected string $uuidd;

    public function mount($uuid)
    {
        $this->uuidd = $uuid;
    }

    public function delete(): void
    {
        dd($this->uuidd);
    }

    public function asd(): void
    {

    }

    public function render()
    {
        return view('livewire.cart.item.delete');
    }
}
