<?php

namespace App\Livewire\Cart;

use App\Models\Cart;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Validate;
use Livewire\Component;

class ItemDelete extends Component
{
    #[Validate('required|uuid')]
    public string $uuid;

    #[Validate('required|integer')]
    public string $cartId;

    public function delete(): void
    {
        $this->authorize('deleteItem', $cart = $this->cart);

        $deleted = $cart->items()->detach($this->uuid);

        if (!$deleted) {
            $this->dispatch('messages-error', 'Произошла ошибка во время удаления товара');
            return;
        }
        $this->dispatch('cart-updated');
        $this->dispatch('messages-success', 'Товар успешно удален');
    }

    #[Computed()]
    public function cart(): Cart
    {
        return Cart::findOrFail($this->cartId);
    }

    public function render()
    {
        return view('livewire.cart.item-delete');
    }
}
