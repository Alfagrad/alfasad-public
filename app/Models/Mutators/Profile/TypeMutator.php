<?php

namespace App\Models\Mutators\Profile;

class TypeMutator
{


    public function __construct(private array $attributes) {}

    public function service(): bool
    {
        return $this->role() == 'Сервис';
    }

    public function dealer(): bool
    {

        return $this->attributes['id'] ?? false && ($this->role() == 'Клиент' || is_null($this->role()) || !$this->role());
    }

    public function guest(): bool
    {
        return !auth()->check();
    }

    private function role(): string
    {
        return $this->attributes['role'] ?? '';
    }

    public function __get(string $key): bool
    {
        return $this->attributes[$key] ?? false;
    }
}
