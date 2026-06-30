<?php

namespace App\Models\Mutators\Profile;

class ConditionsMutator
{


    public function __construct(private array $attributes) {}

    public function available(): bool
    {
        return !$this->blocked() && $this->checked();
    }

    public function blocked(): bool
    {
        return false;
        return $this->attributes['is_blocked'] || $this->attributes['deleted'];
    }

    public function checked(): bool
    {
        return $this->attributes['status'] && $this->attributes['is_checked'];
    }

    public function __get(string $key): bool
    {
        return $this->attributes[$key] ?? false;
    }

    public function conditions(): array
    {
        return [
            [
                ['is_blocked', '!=', 1],
                ['deleted', '!=', 1],
            ]
        ];
    }
}
