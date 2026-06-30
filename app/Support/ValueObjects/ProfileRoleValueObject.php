<?php

namespace App\Support\ValueObjects;

use App\Enums\ProfileRoles;
use Stringable;

class ProfileRoleValueObject implements Stringable
{

    public readonly ProfileRoles $role;

    public function __construct(?string $role)
    {
        $this->role = ProfileRoles::tryFrom($role) ?? ProfileRoles::default();
    }

    public function isClient(): bool
    {
        return $this->role === ProfileRoles::Client;
    }

    public function isClientService(): bool
    {
        return $this->role === ProfileRoles::ClientService;
    }

    public function isGuest(): bool
    {
        return $this->role === ProfileRoles::Guest;
    }

    public function isService(): bool
    {
        return $this->role === ProfileRoles::Service;
    }

    public function __toString(): string
    {
        return $this->role->value;
    }
}
