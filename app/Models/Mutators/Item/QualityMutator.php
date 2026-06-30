<?php

namespace App\Models\Mutators\Item;

use App\Enums\Quality;

class QualityMutator
{


    public function __construct(private ?string $quality) {}


    public function isNew(): bool
    {
        return Quality::New->value == $this->quality;
    }

    public function isCheap(): bool
    {
        return Quality::Cheap->value == $this->quality;
    }

    public function __toString(): string
    {
        return $this->quality;
    }
}
