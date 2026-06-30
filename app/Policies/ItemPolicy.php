<?php

namespace App\Policies;

use App\Models\Item;
use App\Models\User;
use App\Support\ValueObjects\ProfileRoleValueObject;

class ItemPolicy
{
    public function viewAmount(User $user, Item $item): bool
    {
        return in_array($user->role_id, [1, 5, 9]);
    }

    public function viewPriceTag(?User $user, Item $item): bool
    {
        return $user->isAvailable();
    }

    public function viewPrice(?User $user, ?Item $item): bool
    {
        /** @var ProfileRoleValueObject $role */
        $profile = $user->profile;
        $role = $profile?->role ?? false;

        if (!$role) {
            return false;
        }

        return match (true) {
            $role->isService() => $profile->agreement?->isClientService && ($item?->is_component->isSpare() || $item?->isSpare),
            $role->isClient() => true,
            default => false,
        };
    }


    public function viewCount(User $user, Item $item): bool
    {
        /** @var ProfileRoleValueObject $role */
        $role = $user->profile->role;

        return match (true) {
            $role->isService() => $item->is_component->isSpare() || $item->isSpare || $item->is_component->isWork() || $item->isConsumable,
            $role->isClient() && $item->amount->exists() => true,
            default => false,
        };
    }
}
