<?php

namespace App\Livewire;

use App\Livewire\Traits\GetCart;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Carts extends Component
{

    use GetCart;

    public ?int $cartId;

    public function mount(): void
    {
        $this->cartId = $this->carts->first()?->id;
    }

    public function setCartId(int $cartId): void
    {
        $cart = $this->cart($cartId);
        $this->cartId = $cartId;
        $this->dispatch('cart-selected', $cart->id);
    }

    public function delete(): void
    {
        $cart = $this->cart;
        $this->authorize('delete', $cart);
        DB::transaction(function () use ($cart) {
            return $cart->delete();
        });
        $this->cartId = $this->cartMain()->id;
        $this->dispatch('cart-selected', $this->cartId);
        profile()->cart->refresh();
    }

    public function deleteAll(): void
    {
        // TODO сделать
        //        dd()
    }

    public function render()
    {
        return view('livewire.carts');
    }
}
