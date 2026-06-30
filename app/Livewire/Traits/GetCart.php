<?php

namespace App\Livewire\Traits;

use App\Models\Cart;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;

trait GetCart
{

    #[Computed]
    public function carts(): Collection
    {
        return profile()->cart->all();
    }

    #[Computed]
    public function mini(): Collection
    {
        return profile()->cart->mini();
    }

    #[Computed]
    public function cart(?int $cartId = null): Cart
    {
        return profile()->cart->get($cartId ?? $this->cartId);
    }

    #[Computed]
    public function cartMain(): Cart
    {
        return profile()->cart->main();
    }
}
