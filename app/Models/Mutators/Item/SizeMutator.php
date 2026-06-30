<?php

namespace App\Models\Mutators\Item;

class SizeMutator
{

    public function __construct(private ?float $value = null)
    {
    }

    public function __invoke(): string
    {
        $max = 65535;
        return (int)$this->value < $max ? (int)$this->value : 0;
    }

    public function setValue(?float $value): self
    {
        $this->value = $value;
        return $this;
    }
}
