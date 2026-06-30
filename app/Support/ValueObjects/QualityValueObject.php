<?php

namespace App\Support\ValueObjects;

use App\Enums\Quality;
use Stringable;

class QualityValueObject implements Stringable
{


    public function __construct(
        private readonly ?string $quality
    ) {}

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
        return $this->quality ?? '';
    }
}
