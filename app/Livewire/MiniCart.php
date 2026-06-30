<?php

namespace App\Livewire;

use App\Livewire\Traits\CanView;
use App\Livewire\Traits\GetCart;
use App\Models\Cart;
use App\Models\ReturnSaleProductSelected;
use Illuminate\Support\Collection;
use Livewire\Attributes\On;
use Livewire\Component;

class MiniCart extends Component
{

    use CanView, GetCart;

    public int $positions = 0;
    public int $amounts = 0;
    public float $sum = 0;

    public int $returns = 0;

    public function mount(?Collection $carts = null)
    {
        $this->getCartItems($carts);
        $this->getReturnCartItems();
    }

    #[On('count-updated')]
    #[On('cart-updated')]
    public function getCartItems(?Collection $carts = null): void
    {
        $carts = $this->mini();
        $this->positions = $carts->sum('positions');
        $this->amounts = $carts->sum('amount');
        $this->sum = $carts->sum('sum');
    }
    
    #[On('return-updated')]
    public function getReturnCartItems()
    {
        $this->returns = ReturnSaleProductSelected::where('profile_id', profile()->id)->count();
    }

    public function render()
    {
        return $this->canView('livewire.mini-cart', Cart::class);
    }
}
