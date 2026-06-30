<?php

namespace App\Policies;

use App\Models\Cart;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CartPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user?->isAvailable() ?? false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Cart $cart): bool
    {
        return $this->isOwner(...func_get_args());
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(?User $user): bool
    {
        return $user?->isAvailable() ?? false;
    }

    public function createItem(User $user, Cart $cart): bool
    {
        return $this->isOwner(...func_get_args());
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Cart $cart): bool
    {
        return $this->isOwner(...func_get_args());
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Cart $cart): bool
    {
        return $this->isOwner(...func_get_args()) && $user->profile->carts->first()->id !== $cart->id;
    }

    public function deleteItem(User $user, Cart $cart): bool
    {
        return $this->isOwner(...func_get_args());
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Cart $cart): bool
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Cart $cart): bool
    {
        //
    }

    private function isOwner(User $user, Cart $cart): bool
    {
        return $user->isAvailable() && $user->profile->id === $cart->profile_id;
    }
}
